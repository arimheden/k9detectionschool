<?php
    if(isset($_POST['g-recaptcha-response'])){
        $captcha=$_POST['g-recaptcha-response'];
    }
    else
        $captcha = false;

    if(!$captcha){
        echo "Incorrect captcha!";
		exit;
    }
    else{
        $secret = '6Le7HD8uAAAAAAm-t__rQSJeyUhodPUsThAMbFGW';
        $response = json_decode(file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$captcha."&remoteip=".$_SERVER['REMOTE_ADDR']));
        if($response->{'success'}==false)
        {
            echo "Incorrect captcha!";
			exit;
        }
    }

	//... The Captcha is valid you can continue with the rest of your code
	//... Add code to filter access using $response . score
    if ($response->{'success'}==true)
		if ($response->{'score'} <= 0.5) {
			echo "Incorrect captcha!";
			exit;
    } else {
		mail("kontakt@dk9.se","K9 Detection School Course Signup","Name: ".$_POST["name"].", Email: ".$_POST["email"]);
		header("Location: thankyou.html");
	}
?>