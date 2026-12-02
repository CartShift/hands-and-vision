# Bluehost Theme Deployment

Use this checklist when updating the production theme.

Do not use WinSCP Synchronize/Mirror for this site. This is the failure mode that
can leave production with only a partial theme folder: if the local panel points
at a subdirectory such as `inc`, a mirror/sync operation can remove every remote
file that is not present in that partial local folder. WordPress then reports
`Stylesheet is missing` because `style.css` is gone from the active theme root.

## Build The Package

Commit the runtime changes you intend to release. From the theme root, run

```powershell
npm run package:theme
```

The script prints the source commit ID and writes the verified archive to

```text
deploy/hands-and-vision-theme-folder.zip
```

The source is the current Git commit (`HEAD`). The archive includes root PHP
files, `style.css`, `theme.json`, `screenshot.jpg`, and committed files under
`admin/`, `assets/`, `inc/`, `languages/`, `template-parts/`, and `woocommerce/`.
When adding a new top-level runtime directory or root asset, update the selection
in `scripts/build-theme-package.ps1` as part of that change.

Before replacing the release ZIP, the script checks the archived theme header,
required files and directories, and the complete file inventory against that
commit. To validate in isolation, pass a fresh output directory with
`npm run package:theme -- -OutputDir <directory>`. Use the folder ZIP from the
intended commit for the Bluehost upload.

## Upload To Bluehost

1. Open Bluehost File Manager.
2. Go to `wp-content/themes`.
3. Rename the current `hands-and-vision` folder to a timestamped backup, for
   example `hands-and-vision-backup-20260825-1430`.
4. Upload `deploy/hands-and-vision-theme-folder.zip`.
5. Extract the zip inside `wp-content/themes`.
6. Confirm this exact path exists:
   `wp-content/themes/hands-and-vision/style.css`.
7. In WordPress Admin, go to Appearance > Themes and activate `hands-and-vision`
   if needed.
8. Clear Bluehost cache.

## FTP Safety Rule

If using FTP for a tiny hotfix, upload only the specific changed files. Before
uploading, confirm:

- Local side is the full theme root containing `style.css`.
- Remote side is `wp-content/themes/hands-and-vision`.
- You are using Upload, not Synchronize/Mirror.

Stop immediately if the remote `wp-content/themes/hands-and-vision` folder shows
only one subfolder, such as `inc`. That means the active theme has already been
partially overwritten and must be restored from the full zip package.

## Automated Deployments

The legacy Pressidium GitHub Action is disabled by default and must not be used
for Bluehost. The Bluehost deployment path is managed through the verified zip
package above.
