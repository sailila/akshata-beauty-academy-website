AKSHATA MAKEUP ARTIST - WEBSITE SETUP

WHAT YOU NEED
- A domain name and ordinary web hosting with PHP 7.4 or newer (8.x is best).
  Almost any shared "cPanel" or "Linux" plan works.
- No MySQL database is needed. The website keeps its own database file.

PUT IT ONLINE
1. Open the File Manager in your hosting control panel and go to "public_html".
2. Upload the zip file and choose Extract.
3. Open the "akshata-website" folder and move everything inside it,
   including the hidden .htaccess files, up into "public_html".
   Easiest way: select all the folders and files and press Move.
4. Turn on the free SSL certificate in your control panel, so that your address
   starts with https://
5. STRAIGHT AWAY, open  https://your-domain/admin/login.php  and create your
   username and password. Until you do, anyone who finds that page could.
6. Check that  https://your-domain/data/db-name.php  shows "Forbidden"
   or an empty page.

FILL IT IN
The Overview page in the admin panel lists what is still missing.
- Text and contact details: headings, your story, phone, WhatsApp, address
- Gallery photos: choose many photos at once
- Services, Courses, Reviews: add, edit, hide, reorder or delete
- Enquiries: every booking form message is saved here
Descriptions already on the website are starter text. Check that each one is
true for your business. You can type in English, Hindi or Marathi.

IF SOMETHING IS WRONG
- "The data folder is not writable": set the "data" and "uploads" folders to
  permission 755 (or 775) in File Manager.
- "pdo_sqlite is switched off": turn it on under "Select PHP Version" or
  "PHP extensions". Also keep "gd", "exif" and "mbstring" on.
- iPhone photo will not upload: Settings > Camera > Formats > Most Compatible.
- Forgotten password: ask a developer to delete the one row in the "admin" table
  of the database file in "data", then open admin/login.php and create a new one.

BACKUP
Download the "data" and "uploads" folders once a month. They hold everything you
have added. When updating the code, never overwrite those two folders.

TRY IT ON YOUR OWN COMPUTER (needs PHP)
In this folder run:  php -S localhost:8000   then open http://localhost:8000

Fonts: Rozha One (Indian Type Foundry) and Mukta (Ek Type), Open Font License.
