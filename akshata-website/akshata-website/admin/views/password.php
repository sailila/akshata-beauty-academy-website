<h1>Change your password</h1>
<form method="post" class="fields"><?= token_field() ?><fieldset>
<label class="field">Current password<input type="password" name="current" required autocomplete="current-password"></label>
<label class="field">New password<small>At least 10 characters</small><input type="password" name="new" required minlength="10" autocomplete="new-password"></label>
<label class="field">New password again<input type="password" name="again" required autocomplete="new-password"></label></fieldset>
<button class="b main" name="do" value="password">Change password</button></form>
