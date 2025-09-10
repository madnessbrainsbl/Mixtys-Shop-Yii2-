<?php
use yii\helpers\Html;

/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\MessageInterface the message being composed */
/* @var $content string main view render result */
?>
<?php $this->beginPage(); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html dir="ltr" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=3Dedge" />
		<meta name="viewport" content="width=3Ddevice-width"/>
		<title> </title>
		<style type="text/css">
			.monochrome-email,td{font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Oxygen,Ubuntu,Cantarell,Fira Sans,Droid Sans,Helvetica Neue,sans-serif;-webkit-font-smoothing:subpixel-antialiased}
			.monochrome-email{text-align:left;line-height:1.5;max-width:600px;padding-top:32px;padding-left:64px;padding-right:64px}
			@media only screen and (max-device-width:480px){
				.monochrome-email{padding-top:0;padding-left:16px;padding-right:16px;max-width:100%;}
			}
			.monochrome-email-button-hover{transition:background 140ms ease-in}
			.monochrome-email-button-hover:hover{background:rgba(58,56,52,.08);}
			#__bodyTable__ {margin: 0;padding: 0;width: 100% !important;}
		</style>
		<!--[if gte mso 9]>
		<xml>
	    	<o:OfficeDocumentSettings>
				<o:AllowPNG/>
				<o:PixelsPerInch>96</o:PixelsPerInch>
			</o:OfficeDocumentSettings>
		</xml>
		<![endif]-->
	</head>
	<body bgcolor="#FFFFFF" width="100%" style="-webkit-font-smoothing: antialiased; width:100% !important; background:#FFFFFF;-webkit-text-size-adjust:none; margin:0; padding:0; min-width:100%; direction: ltr;">
		<?php $this->beginBody(); ?>
		<div style="color:transparent;visibility:hidden;opacity:0;font-size:0px;border:0;max-height:1px;width:1px;margin:0px;padding:0px;border-width:0px!important;display:none!important;line-height:0px!important;">
			<img border="0" width="1" height="1" src="data:image/png;base64,7008405" />
		</div>
		<table bgcolor="#FFFFFF" id="__bodyTable__" width="100%" style="-webkit-font-smoothing: antialiased; width:100% !important; background:#FFFFFF;-webkit-text-size-adjust:none; margin:0; padding:0; min-width:100%">
			<tr>
				<td align="center">
					<span style="display: none !important; color: #FFFFFF; margin:0; padding:0; font-size:1px; line-height:1px;"> </span>
					<div class="monochrome-email">
						<img style="visibility:hidden;display:none;width:0;height:0;color:transparent;background:transparent" src="data:image/png;base64,3386394"/>
						<div style="margin-bottom:32px;">
							<img style="visibility:hidden;display:none;width:0;height:0;color:transparent;background:transparent" src="data:image/png;base64,8239217"/>
							<a href="http://51.250.110.214/" style="color:inherit">
								<img width="150" class="monochrome-email-logo" src="http://51.250.110.214/app/mail/images/logotype.png" style="display:inline-block;"/>
							</a>
						</div>
						
						<?=$content?>
						
						<img style="visibility:hidden;display:none;width:0;height:0;color:transparent;background:transparent" src="data:image/png;base64,3386394"/>
						<div style="margin-top:32px;">
							<img style="visibility:hidden;display:none;width:0;height:0;color:transparent;background:transparent" src="data:image/png;base64,8239217"/>
							<a href="http://51.250.110.214/" style="color:inherit">
								<img width="150" class="monochrome-email-logo" src="http://51.250.110.214/app/mail/images/logotype.png" style="display:inline-block;margin-bottom:8px"/>
							</a>
						</div>
					</div>
				</td>
			</tr>
		</table>
		<?php $this->endBody(); ?>
	</body>
</html>
<?php $this->endPage(); ?>