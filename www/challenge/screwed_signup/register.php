<?php
require_once dirname(__DIR__) . '/WCChallenge.php';
$chall = WCChallenge::load(__DIR__);
$chall->showHeader();

require_once('screwed_signup.include');
if (isset($_POST['register'])) {
	screwed_signupRegister($chall);
}

?>
<?php screwed_signupNavigation($chall, 'login.php', 'btn_login'); ?>

<?php htmlTitleBox($chall->trans('register_title'), $chall->trans('register_info')); ?>

<form action="" method="post">
	<?php #Session::CSRF(); ?>
	<table>
		<tr>
			<td><?php echo $chall->trans('th_username'); ?></td>
			<td><input type="text" name="username" value="" /></td>
		</tr>
		<tr>
			<td><?php echo $chall->trans('th_password'); ?></td>
			<td><input type="text" name="password" value="" /></td>
		</tr>
		<tr>
			<td><input type="submit" name="register" value="<?php echo $chall->trans('btn_register'); ?>" /></td>
			<td></td>
		</tr>
	</table>
</form>

<?php
echo $chall->copyrightFooter();
require_once('challenge/html_foot.php');
?>
