<?php

class Auth
{
	public function authorize($user)
	{
		$_SESSION['is_auth'] = true;
		$_SESSION['userid'] = $user['id'];
		$_SESSION['username'] = $user['name'];
		$_SESSION['userlevel'] = $user['userlevel'];
	}

	public function deauthorize()
	{
		unset($_SESSION['is_auth']);
		unset($_SESSION['userid']);
		unset($_SESSION['username']);
		unset($_SESSION['userlevel']);
	}

	public function check()
	{
		if (!empty($_SESSION['is_auth']))
			return true;
		else
			return false;
	}

	public function checkLevel($level)
	{
		if ($_SESSION['userlevel'] <= $level)
			return true;
		else
			return false;
	}
}
