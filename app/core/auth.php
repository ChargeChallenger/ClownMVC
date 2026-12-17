<?php

class Auth
{
	public static function authorize($user)
	{
		$_SESSION['is_auth'] = true;
		$_SESSION['userid'] = $user['id'];
		$_SESSION['username'] = $user['name'];
		$_SESSION['userlevel'] = $user['userlevel'];
	}

	public static function deauthorize()
	{
		unset($_SESSION['is_auth']);
		unset($_SESSION['userid']);
		unset($_SESSION['username']);
		unset($_SESSION['userlevel']);
	}

	public static function check()
	{
		if (!empty($_SESSION['is_auth']))
			return true;
		else
			return false;
	}

	public static function checkLevel($level)
	{
		if (!empty($_SESSION['userlevel']) && $_SESSION['userlevel'] <= $level)
			return true;
		else
			return false;
	}
}
