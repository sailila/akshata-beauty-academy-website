# Admin panel setup

This branch adds a Supabase-backed content dashboard while keeping the static HTML/CSS/JS site and existing media intact.

1. Create a Supabase project at https://supabase.com.
2. Run all SQL in `supabase/schema.sql` in Supabase SQL Editor.
3. Edit `supabase-config.js` with Project URL and public anon/publishable key from Project Settings → API. Never use service_role key in browser code.
4. In Supabase Authentication → Users, create the admin email/password. Copy its UUID and run `insert into public.admin_users(user_id) values ('YOUR-USER-UUID');` in SQL Editor.
5. Open `/admin/` on the Vercel deployment and sign in.
6. Upload media or edit the supported content fields. Public site loads published CMS content from Supabase.

Existing files are not removed. Image upload limit 10 MB; video upload limit 100 MB. Public read is enabled for the portfolio bucket; upload and deletion are limited by RLS to approved admin UUIDs.

Vercel: review the preview for this branch, then merge the pull request to main to publish. Configure the Supabase keys before expecting CMS operations to work.
