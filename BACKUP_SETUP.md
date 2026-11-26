# Monthly backup to your own Google Drive (one-time setup, about 15 minutes)

What it does: every month the site saves old audit-trail / attendance / delivery-log rows (and a full copy of your important
tables, without passwords) as small compressed files in a folder called "LASU CNS Backups" in YOUR Google Drive, and only after
the upload succeeds does it remove those old rows from the database. If the upload fails, nothing is deleted.
Until you finish this guide the site uses Cloudinary as a temporary destination, so it still works.

## 1. Create the Google access (Google Cloud console)
1. Go to https://console.cloud.google.com and sign in with the Google account whose Drive will hold the backups.
2. Create a new project (name it "LASU CNS Backups").
3. Menu > APIs & Services > Library > search "Google Drive API" > Enable.
4. Menu > APIs & Services > OAuth consent screen:
   - User type: External > Create. App name: LASU CNS Backups. Your email for support and developer contact. Save.
   - Scopes: add `.../auth/drive.file` (this lets the app see ONLY the files it creates, nothing else in your Drive).
   - Test users: add your own Gmail address.
   - IMPORTANT: back on the consent screen press "Publish app" (Publishing status: In production).
     Apps left in "Testing" make Google expire the refresh token after 7 days, and the backups would silently stop.
     Google will show an "unverified app" warning when you authorise; that is normal for your own private app.
5. Menu > APIs & Services > Credentials > Create credentials > OAuth client ID:
   - Application type: Web application. Name: LASU CNS.
   - Authorised redirect URIs: add exactly `https://developers.google.com/oauthplayground`
   - Create. Copy the Client ID and the Client secret.

## 2. Get the refresh token (OAuth Playground)
1. Open https://developers.google.com/oauthplayground
2. Click the gear icon (top right) > tick "Use your own OAuth credentials" > paste your Client ID and Client secret > Close.
3. Left side, Step 1: find "Drive API v3" and choose `https://www.googleapis.com/auth/drive.file` > Authorize APIs.
   Sign in, press Continue on the unverified-app page, allow access.
4. Step 2: press "Exchange authorization code for tokens". Copy the **Refresh token** (a long text starting with 1//).

## 3. Give the three values to the website
In Vercel > your project > Settings > Environment Variables (Production) add:

    GOOGLE_DRIVE_CLIENT_ID      = (client id)
    GOOGLE_DRIVE_CLIENT_SECRET  = (client secret)
    GOOGLE_DRIVE_REFRESH_TOKEN  = (refresh token)
    CRON_SECRET                 = (any long random text, 30+ characters; Vercel sends it to the scheduled jobs)

Redeploy. Then open Developer > Health > "Take full snapshot now". A folder "LASU CNS Backups" appears in your Drive with the file.
The Health page shows "Destination: Google Drive".

## 4. Good to know
- Schedule (already in vercel.json): a daily light clean-up at 03:00 UTC and the backup/archive on the 1st to 3rd of each month at 02:00 UTC.
  (The free Vercel plan allows two daily jobs.) You can also press the buttons on the Health page any time.
- Restoring: the files are normal gzip CSV / JSON; open them with 7-Zip and Excel. Ask me if you ever need a restore command.
- Files in Drive count against your Google storage (15 GB free). A year of audit trail is a few hundred KB.
- If you ever change your Google password or remove the app's access, create a new refresh token (step 2) and replace the variable.
