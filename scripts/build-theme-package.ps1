param([string] $OutputDir = "deploy")

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

$ThemeRoot = Split-Path -Parent $PSScriptRoot
$ThemeName = "hands-and-vision"
$Directories = @("admin", "assets", "inc", "languages", "template-parts", "woocommerce")
$RootAssets = @("style.css", "theme.json", "screenshot.jpg")
$RequiredFiles = $RootAssets + @("index.php", "functions.php", "single-service.php")

$Commit = git -C $ThemeRoot rev-parse --verify HEAD
if ($LASTEXITCODE -ne 0) { throw "Cannot resolve the release commit." }

# Read the commit inventory as UTF-8, keeping spaces and non-ASCII paths intact.
$PreviousEncoding = [Console]::OutputEncoding
try {
    [Console]::OutputEncoding = [Text.UTF8Encoding]::new($false)
    $Tree = git -C $ThemeRoot ls-tree -rz --name-only $Commit
    if ($LASTEXITCODE -ne 0) { throw "Cannot read the release tree." }
} finally {
    [Console]::OutputEncoding = $PreviousEncoding
}
$Paths = $Tree -split [char]0
$RootFiles = @($Paths | Where-Object { $_ -cmatch '^[^/]+\.php$' }) + $RootAssets
$Selection = $RootFiles + $Directories
$Expected = @($Paths | Where-Object {
    $Top = $_.Split('/')[0]
    $_ -cin $RootFiles -or ($_.Contains('/') -and $Top -cin $Directories)
})

foreach ($File in $RequiredFiles) {
    if ($File -cnotin $Expected) { throw "Missing required release file $File." }
}
foreach ($Directory in $Directories) {
    if (-not ($Expected -clike "$Directory/*")) { throw "Empty release directory $Directory." }
}

if (-not [IO.Path]::IsPathRooted($OutputDir)) {
    $OutputDir = Join-Path $ThemeRoot $OutputDir
}
$Destination = [IO.Directory]::CreateDirectory($OutputDir).FullName
$ZipPath = Join-Path $Destination "$ThemeName-theme-folder.zip"
$TemporaryZip = Join-Path $Destination ("theme-" + [guid]::NewGuid() + ".tmp")

try {
    git -C $ThemeRoot archive --format=zip "--prefix=$ThemeName/" "--output=$TemporaryZip" $Commit -- @Selection
    if ($LASTEXITCODE -ne 0) { throw "Git archive failed for $Commit." }

    Add-Type -AssemblyName System.IO.Compression.FileSystem
    $Zip = [IO.Compression.ZipFile]::OpenRead($TemporaryZip)
    try {
        $Actual = @($Zip.Entries | Where-Object Name | ForEach-Object FullName)
        $ExpectedEntries = @($Expected | ForEach-Object { "$ThemeName/$_" })
        $Difference = Compare-Object $ExpectedEntries $Actual -CaseSensitive
        if ($Difference) { throw "ZIP inventory differs from commit $Commit at $($Difference[0].InputObject)." }

        $Reader = [IO.StreamReader]::new($Zip.GetEntry("$ThemeName/style.css").Open())
        try {
            if ($Reader.ReadToEnd() -notmatch '(?m)^Theme Name:\s*Hand and Vision[ \t]*\r?$') {
                throw "Invalid theme header in the archived style.css."
            }
        } finally {
            $Reader.Dispose()
        }
    } finally {
        $Zip.Dispose()
    }

    if ([IO.File]::Exists($ZipPath)) {
        [IO.File]::Replace($TemporaryZip, $ZipPath, [System.Management.Automation.Language.NullString]::Value)
    } else {
        [IO.File]::Move($TemporaryZip, $ZipPath)
    }
} finally {
    if ([IO.File]::Exists($TemporaryZip)) { [IO.File]::Delete($TemporaryZip) }
}
Write-Host "Verified $($Expected.Count) files from commit $Commit"
Write-Host $ZipPath
