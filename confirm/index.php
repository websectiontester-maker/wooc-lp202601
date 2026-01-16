<?php header("Content-Type:text/html;charset=utf-8"); ?>
<?php //error_reporting(E_ALL | E_STRICT);
##-----------------------------------------------------------------------------------------------------------------##
#
#  PHPメールプログラム　フリー版 ver2.0.4 最終更新日2024/05/24
#　改造や改変は自己責任で行ってください。
#
#  HP: http://www.php-factory.net/
#
#  重要！！サイトでチェックボックスを使用する場合のみですが。。。
#  チェックボックスを使用する場合はinputタグに記述するname属性の値を必ず配列の形にしてください。
#  例　name="当サイトをしったきっかけ[]"  として下さい。
#  nameの値の最後に[と]を付ける。じゃないと複数の値を取得できません！
#
##-----------------------------------------------------------------------------------------------------------------##
if (version_compare(PHP_VERSION, '5.1.0', '>=')) {//PHP5.1.0以上の場合のみタイムゾーンを定義
	date_default_timezone_set('Asia/Tokyo');//タイムゾーンの設定（日本以外の場合には適宜設定ください）
}
/*-------------------------------------------------------------------------------------------------------------------
* ★以下設定時の注意点　
* ・値（=の後）は数字以外の文字列（一部を除く）はダブルクオーテーション「"」、または「'」で囲んでいます。
* ・これをを外したり削除したりしないでください。後ろのセミコロン「;」も削除しないください。
* ・また先頭に「$」が付いた文字列は変更しないでください。数字の1または0で設定しているものは必ず半角数字で設定下さい。
* ・メールアドレスのname属性の値が「Email」ではない場合、以下必須設定箇所の「$Email」の値も変更下さい。
* ・name属性の値に半角スペースは使用できません。
*以上のことを間違えてしまうとプログラムが動作しなくなりますので注意下さい。
-------------------------------------------------------------------------------------------------------------------*/


//---------------------------　必須設定　必ず設定してください　-----------------------

//サイトのトップページのURL　※デフォルトでは送信完了後に「トップページへ戻る」ボタンが表示され、そのリンク先です。
$site_top = "../";

//管理者のメールアドレス（送信先） ※メールを受け取るメールアドレス(複数指定する場合は「,」で区切ってください 例 $to = "aa@aa.aa,bb@bb.bb";)
$to = "w-pm@wooc.co.jp";

//送信元（差出人）メールアドレス（管理者宛て、及びユーザー宛メールの送信元（差出人）メールアドレスです）
//必ず実在するメールアドレスでかつ出来る限り設置先サイトのドメインと同じドメインのメールアドレスとしてください（でないと「なりすまし」扱いされます）
//管理者宛てメールの返信先（reply）はユーザーが入力したメールアドレスになりますので返信時はユーザーのメールアドレスが送信先に設定されます）
$from = "w-pm@wooc.co.jp";

//管理者宛メールの送信元（差出人）にユーザーが入力したメールアドレスを表示する(する=1, しない=0)
//ユーザーのメールアドレスを含めることでメーラー上で管理しやすくなる機能です。
//例 example@gmail.com <from@sample.jp>（example@gmail.comがユーザーメールアドレス、from@sample.jpが↑の$fromで設定したメールアドレスです）
$from_add = 0;

//フォームのメールアドレス入力箇所のname属性の値（name="○○"　の○○部分）
$Email = "メールアドレス";
//---------------------------　必須設定　ここまで　------------------------------------


//---------------------------　セキュリティ、スパム防止のための設定　------------------------------------

//スパム防止のためのリファラチェック（フォーム側とこのファイルが同一ドメインであるかどうかのチェック）(する=1, しない=0)
//※有効にするにはこのファイルとフォームのページが同一ドメイン内にある必要があります
$Referer_check = 1;

//リファラチェックを「する」場合のドメイン ※設置するサイトのドメインを指定して下さい。
//もしこの設定が間違っている場合は送信テストですぐに気付けます。
$Referer_check_domain = $_SERVER['SERVER_NAME'];

/*セッションによるワンタイムトークン（CSRF対策、及びスパム防止）(する=1, しない=0)
※ただし、この機能を使う場合は↓の送信確認画面の表示が必須です。（デフォルトではON（1）になっています）
※【重要】ガラケーは機種によってはクッキーが使えないためガラケーの利用も想定してる場合は「0」（OFF）にして下さい（PC、スマホは問題ないです）*/
$useToken = 1;
//---------------------------　セキュリティ、スパム防止のための設定　ここまで　------------------------------------


//---------------------- 任意設定　以下は必要に応じて設定してください ------------------------

// Bccで送るメールアドレス(複数指定する場合は「,」で区切ってください 例 $BccMail = "aa@aa.aa,bb@bb.bb";)
$BccMail = "";

// 管理者宛に送信されるメールのタイトル（件名）
$subject = "LPからお問い合わせがありました";

// 送信確認画面の表示(する=1, しない=0)
$confirmDsp = 1;

// 送信完了後に自動的に指定のページ(サンクスページなど)に移動する(する=1, しない=0)
// CV率を解析したい場合などはサンクスページを別途用意し、URLをこの下の項目で指定してください。
// 0にすると、デフォルトの送信完了画面が表示されます。
$jumpPage = 1;

// 送信完了後に表示するページURL（上記で1を設定した場合のみ）※httpから始まるURLで指定ください。（相対パスでも基本的には問題ないです）
$thanksPage = "../thanks/";

// 必須入力項目を設定する(する=1, しない=0)
$requireCheck = 1;

// 追加
global $form_parts_name;
$form_parts_name = ['郵便番号', '都道府県', '市区郡町村', '番地以降', '建物名', '部屋番号', '専有面積', '専有面積の単位', '間取り', '個人・法人', '姓', '名', 'せい', 'めい', '電話番号', 'メールアドレス', 'ご住所', '住所と査定物件所在地', 'プライバシーポリシー'];

/* 必須入力項目(入力フォームで指定したname属性の値を指定してください。（上記で1を設定した場合のみ）
値はシングルクォーテーションで囲み、複数の場合はカンマで区切ってください。フォーム側と順番を合わせると良いです。
配列の形「name="○○[]"」の場合には必ず後ろの[]を取ったものを指定して下さい。*/
$require = array('都道府県', '建物名', '専有面積', '専有面積の単位', '姓', '名', 'せい', 'めい', 'メールアドレス', 'プライバシーポリシー');


//----------------------------------------------------------------------
//  自動返信メール設定(START)
//----------------------------------------------------------------------

// 差出人に送信内容確認メール（自動返信メール）を送る(送る=1, 送らない=0)
// 送る場合は、フォーム側のメール入力欄のname属性の値が上記「$Email」で指定した値と同じである必要があります
$remail = 1;

//自動返信メールの送信者欄に表示される名前　※あなたの名前や会社名など（もし自動返信メールの送信者名が文字化けする場合ここは空にしてください）
$refrom_name = "株式会社WOOC";

// 差出人に送信確認メールを送る場合のメールのタイトル（上記で1を設定した場合のみ）
$re_subject = "【自動返信】お問い合わせありがとうございます（WOOC）";

//フォーム側の「名前」箇所のname属性の値　※自動返信メールの「○○様」の表示で使用します。
//指定しない、または存在しない場合は、○○様と表示されないだけです。あえて無効にしてもOK
$dsp_name = '';

//自動返信メールの冒頭の文言 ※日本語部分のみ変更可
$remail_text = <<< TEXT
この度は、WOOCに関するお問い合わせをいただき、誠にありがとうございます。

以下の内容でお問い合わせを受け付けいたしました。
担当者にて内容を確認のうえ、３営業日以内にメールにてご連絡させて頂きます。

TEXT;


//自動返信メールに署名（フッター）を表示(する=1, しない=0)※管理者宛にも表示されます。
$mailFooterDsp = 1;

//上記で「1」を選択時に表示する署名（フッター）（FOOTER～FOOTER;の間に記述してください）
$mailSignature = <<< FOOTER

※本メールは自動返信のため、こちらにご返信いただいても回答できない場合がございます。
※万一、数日経っても連絡がない場合は、お手数ですが再度お問い合わせいただけますと幸いです。

今後とも何卒よろしくお願いいたします。

株式会社WOOC
住所：〒141-0031　東京都品川区 西五反田2-30-4 BR五反田7F
FOOTER;


//----------------------------------------------------------------------
//  自動返信メール設定(END)
//----------------------------------------------------------------------

//メールアドレスの形式チェックを行うかどうか。(する=1, しない=0)
//※デフォルトは「する」。特に理由がなければ変更しないで下さい。メール入力欄のname属性の値が上記「$Email」で指定した値である必要があります。
$mail_check = 1;

//全角英数字→半角変換を行うかどうか。(する=1, しない=0)
$hankaku = 0;

//全角英数字→半角変換を行う項目のname属性の値（name="○○"の「○○」部分）
//※複数の場合にはカンマで区切って下さい。（上記で「1」を指定した場合のみ有効）
//配列の形「name="○○[]"」の場合には必ず後ろの[]を取ったものを指定して下さい。
$hankaku_array = array('郵便番号', '電話番号');

//-fオプションによるエンベロープFrom（Return-Path）の設定(する=1, しない=0)　
//※宛先不明（間違いなどで存在しないアドレス）の場合に 管理者宛に「Mail Delivery System」から「Undelivered Mail Returned to Sender」というメールが届きます。
//サーバーによっては稀にこの設定が必須の場合もあります。
//設置サーバーでPHPがセーフモードで動作している場合は使用できませんので送信時にエラーが出たりメールが届かない場合は「0」（OFF）として下さい。
$use_envelope = 1;

//機種依存文字の変換
/*たとえば㈱（かっこ株）や①（丸1）、その他特殊な記号や特殊な漢字などは変換できずに「？」と表示されます。それを回避するための機能です。
確認画面表示時に置換処理されます。「変換前の文字」が「変換後の文字」に変換され、送信メール内でも変換された状態で送信されます。（たとえば「㈱」の場合、「（株）」に変換されます）
必要に応じて自由に追加して下さい。ただし、変換前の文字と変換後の文字の順番と数は必ず合わせる必要がありますのでご注意下さい。*/

//変換前の文字
$replaceStr['before'] = array('①','②','③','④','⑤','⑥','⑦','⑧','⑨','⑩','№','㈲','㈱','髙', '㎡');
//変換後の文字
$replaceStr['after'] = array('(1)','(2)','(3)','(4)','(5)','(6)','(7)','(8)','(9)','(10)','No.','（有）','（株）','高' , 'm2');

//------------------------------- 任意設定ここまで ---------------------------------------------


// 以下の変更は知識のある方のみ自己責任でお願いします。

//----------------------------------------------------------------------
//  関数実行、変数初期化
//----------------------------------------------------------------------

//
global $form_parts_data;
$form_parts_data = [];
foreach($form_parts_name as $name) {
	$form_parts_data[$name] = [];
	if (isset($_POST[$name])) {
		$form_parts_data[$name]['value'] = $_POST[$name];
	}
}


//トークンチェック用のセッションスタート
if($useToken == 1 && $confirmDsp == 1){
	session_name('PHPMAILFORMSYSTEM');
	session_start();
}
$encode = "UTF-8";//このファイルの文字コード定義（変更不可）
if(isset($_GET)) $_GET = sanitize($_GET);//NULLバイト除去//
if(isset($_POST)) $_POST = sanitize($_POST);//NULLバイト除去//
if(isset($_COOKIE)) $_COOKIE = sanitize($_COOKIE);//NULLバイト除去//
if($encode == 'SJIS') $_POST = sjisReplace($_POST,$encode);//Shift-JISの場合に誤変換文字の置換実行
$funcRefererCheck = refererCheck($Referer_check,$Referer_check_domain);//リファラチェック実行

//変数初期化
$sendmail = 0;
$empty_flag = 0;
$post_mail = '';
$errm ='';
$header ='';
$isCrearedRequire = false;

if($requireCheck == 1) {
	$requireResArray = requireCheck($require); //必須チェック実行し返り値を受け取る
	$errm = $requireResArray['errm'];
	$empty_flag = $requireResArray['empty_flag'];
}
//メールアドレスチェック
if(empty($errm)){
	$isCrearedRequire = true;

	foreach($_POST as $key=>$val) {
		if($val == "confirm_submit") $sendmail = 1;
		if($key == $Email) $post_mail = h($val);
		if($key == $Email && $mail_check == 1 && !empty($val)){
			if(!checkMail($val)){
				$errm .= "<p class=\"error_messe\">【".$key."】はメールアドレスの形式が正しくありません。</p>\n";
				$empty_flag = 1;
				//
				if (isset($form_parts_data[$key])) {
					$form_parts_data[$key]['error'] = 'メールアドレスの形式が正しくありません。';
				}
			}
		}
	}
}

if(($confirmDsp == 0 || $sendmail == 1) && $empty_flag != 1){

	//トークンチェック（CSRF対策）※確認画面がONの場合のみ実施
	if($useToken == 1 && $confirmDsp == 1){
		if(empty($_SESSION['mailform_token']) || ($_SESSION['mailform_token'] !== $_POST['mailform_token'])){
			exit('ページ遷移が不正です');
		}
		if(isset($_SESSION['mailform_token'])) unset($_SESSION['mailform_token']);//トークン破棄
		if(isset($_POST['mailform_token'])) unset($_POST['mailform_token']);//トークン破棄
	}

	//差出人に届くメールをセット
	if($remail == 1) {
		$userBody = mailToUser($_POST,$dsp_name,$remail_text,$mailFooterDsp,$mailSignature,$encode);
		$reheader = userHeader($refrom_name,$from,$encode);
		$re_subject = "=?iso-2022-jp?B?".base64_encode(mb_convert_encoding($re_subject,"JIS",$encode))."?=";
	}
	//管理者宛に届くメールをセット
	$adminBody = mailToAdmin($_POST,$subject,$mailFooterDsp,$mailSignature,$encode,$confirmDsp);
	$header = adminHeader($post_mail,$BccMail);
	$subject = "=?iso-2022-jp?B?".base64_encode(mb_convert_encoding($subject,"JIS",$encode))."?=";

	//-fオプションによるエンベロープFrom（Return-Path）の設定(safe_modeがOFFの場合かつ上記設定がONの場合のみ実施)
	if($use_envelope == 0){
		mail($to,$subject,$adminBody,$header);
		if($remail == 1 && !empty($post_mail)) {
			mail($post_mail,$re_subject,$userBody,$reheader);
		}
	}else{
		mail($to,$subject,$adminBody,$header,'-f'.$from);
		if($remail == 1 && !empty($post_mail)) {
			mail($post_mail,$re_subject,$userBody,$reheader,'-f'.$from);
		}
	}
}
else if($confirmDsp == 1){

/*　▼▼▼送信確認画面のレイアウト※編集可　オリジナルのデザインも適用可能▼▼▼　*/
?><?php
//
// form の 送信先の調整
// このファイル自身が index.php の場合、サーバーの設定によりリダイレクト（/index.php → /）でPOSTの内容が消えてしまう場合があるので調整
// ※<form>の action属性を h($action_url) にすること

$action_url = $_SERVER['SCRIPT_NAME'];
$action_url = ('/index.php' == substr($action_url, -10)) ? substr($action_url, 0, -9) : $action_url;

//
// 送信内容表示部より前のhtml読み込み
//
readfile('./mail.php.header.html');

/* <!-- ▲ Headerやその他コンテンツなど　※自由に編集可 ▲--> */
/* <!-- ▼************ 送信内容表示部　※編集は自己責任で ************ ▼--> */
?>
		<main id="main">


			<!-- 賃料査定フォーム -->
			<section class="p-section p-section--visible p-bg-color3 pt:2.5 pt:5/pc pb:1 pb:0/pc z-index:0">
				<div id="anchor_form" class="p-anchor"></div>

				<div class="p-bg-section-head p-bg-color1 :flex" style="--height: 130; --height--pc: 260; background-image: url(../assets/img/common/bg_blue-bilding_pc.png); background-repeat: repeat-x; background-position: center bottom;">
				</div>
				<div class="p-bg-section-foot p-bg-color1" style="--height: 0; --height--pc: 200;"></div>

				<form class="p-form" action="<?php echo h($action_url); ?>" method="post">

					<!-- 送信データ -->
					<table class=":none">

<?php echo confirmOutput($_POST); //入力内容を表示?>

					</table>
					<input type="hidden" name="httpReferer" value="<?php echo h($_SERVER['HTTP_REFERER']);?>">
					<input type="hidden" name="mail_set" value="confirm_submit">
					<!--/送信データ -->

					<div class="p-forms-block p-forms-block--confirm">
						<figure class="p-forms-block__pic-clip">
							<picture>
								<source srcset="../assets/img/form/form_top-clip_pc.png" width="150" height="40" media="(min-width: 751px)">
								<img src="../assets/img/form/form_top-clip_sp.png" width="150" height="50" loading="lazy" alt="">
							</picture>
						</figure>

						<h2 class="p-forms-block__title">
							<picture>
								<source srcset="../assets/img/form/form_top-title_pc.png" width="900" height="150" media="(min-width: 751px)">
								<img src="../assets/img/form/form_top-title_sp.png" width="620" height="220" loading="lazy" alt="無料まずは賃料査定。３営業日以内にご返信致します。※賃貸物件情報をご入力下さい。">
							</picture>
						</h2>

						<ol class="p-forms-block__steps mt:1 mt:1.5/pc">
							<li class="p-forms-block__step">❶入力</li>
							<li class="p-forms-block__step p-forms-block__step--current">❷確認</li>
							<li class="p-forms-block__step">完了</li>
						</ol>

<?php if ($empty_flag == 1) : ?>
						<h2 class="font:20 font:28/pc text:center  p-color--error mt:1.5">下記項目に<span class=":ib">入力エラーがあります</span></h2>
						<p class="text:center p-color--error mt:1 mb:2.5">内容をご確認の上「入力画面に戻る」<span class=":ib">ボタンにて修正をお願いいたします。</span></p>

<?php else: ?>
						<h2 class="font:20 font:28/pc text:center mt:1.5">内容確認画面</h2>
						<p class="text:center mt:1 mb:2.5">以下の内容で間違いがなければ、<span class=":ib">「送信する」ボタンを押してください。</span></p>

<?php endif; ?>


						<h3 class="p-forms-block__form-title mt:1.5 mt:2/pc">物件情報</h3>
						<div class="p-forms-block__container p-forms-block__container--confirm mt:.5 mt:1/pc pt:0 pt:1/pc">

<?php if (is_necessary_output_form_parts_area('郵便番号')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--postal-code">
								<dt class="p-form-unit__labels"><label for="form_postal-code">郵便番号</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('郵便番号'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('都道府県')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--address1">
								<dt class="p-form-unit__labels"><label for="form_address1">都道府県</label><span class="__req">必須</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('都道府県'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('市区郡町村')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--address2">
								<dt class="p-form-unit__labels"><label for="form_address2">市区郡町村</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('市区郡町村'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('番地以降')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--address3">
								<dt class="p-form-unit__labels"><label for="form_address3">番地以降</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('番地以降'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('建物名')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--address4">
								<dt class="p-form-unit__labels"><label for="form_address4">建物名</label><span class="__req">必須</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('建物名'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('部屋番号')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--address4">
								<dt class="p-form-unit__labels"><label for="form_address4">部屋番号</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('部屋番号'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('専有面積')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc">
								<dt class="p-form-unit__labels"><label for="form_area">専有面積</label><span class="__req">必須</span></dt>
								<dd class="p-form-unit__inputs">
									<?php
										$txt1 = get_form_parts_value('専有面積');
										$err1 = get_form_parts_error('専有面積');
										$txt1 = $txt1 ? $txt1 : '';
										$err1 = $err1 ? '<span class="__error">'.$err1.'</span><br>'."\n" : '';
										$txt2 = get_form_parts_value('専有面積の単位');
										$err2 = get_form_parts_error('専有面積の単位');
										$txt2 = $txt2 ? $txt2 : '';
										$err2 = $err2 ? '(単位)<span class="__error">'.$err2.'</span><br>'."\n" : '';
										echo $txt1.' '.$txt2.$err1.$err2;
									?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('間取り')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--floor-plan">
								<dt class="p-form-unit__labels"><label for="form_floor-plan">間取り</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('間取り'); ?>
								</dd>
							</dl>
<?php endif; ?>
						</div>

						<h3 class="p-forms-block__form-title mt:2.5 mt:3/pc">お客様情報</h3>
						<div class="p-forms-block__container  p-forms-block__container--confirm mt:.75 mt:1/pc pt:.25/pc">

<?php if (is_necessary_output_form_parts_area('個人・法人')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--cust-type">
								<dt class="p-form-unit__labels"><span class="__label">個人・法人</span><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('個人・法人'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('姓') || is_necessary_output_form_parts_area('名')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--cust-name">
								<dt class="p-form-unit__labels"><span class="__label">お名前</span><span class="__req">必須</span></dt>
								<dd class="p-form-unit__inputs">
									<?php
										$txt1 = get_form_parts_value('姓');
										$txt2 = get_form_parts_value('名');
										$txt3 = ($txt1 || $txt2) ? ($txt1 ? ($txt1.'　'.$txt2."<br>\n") : $txt2."<br>\n") : '';
										$err1 = get_form_parts_error('姓');
										$err2 = get_form_parts_error('名');
										$err1 = $err1 ? '(姓) <span class="__error">'.$err1.'</span><br>'."\n" : '';
										$err2 = $err2 ? '(名) <span class="__error">'.$err2.'</span><br>'."\n" : '';
										echo $txt3.$err1.$err2;
									?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('せい') || is_necessary_output_form_parts_area('めい')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--cust-name">
								<dt class="p-form-unit__labels"><span class="__label">ふりがな</span><span class="__req">必須</span></dt>
								<dd class="p-form-unit__inputs">
									<?php
										$txt1 = get_form_parts_value('せい');
										$txt2 = get_form_parts_value('めい');
										$txt3 = ($txt1 || $txt2) ? ($txt1 ? ($txt1.'　'.$txt2."<br>\n") : $txt2."<br>\n") : '';
										$err1 = get_form_parts_error('せい');
										$err2 = get_form_parts_error('めい');
										$err1 = $err1 ? '(せい) <span class="__error">'.$err1.'</span><br>'."\n" : '';
										$err2 = $err2 ? '(めい) <span class="__error">'.$err2.'</span><br>'."\n" : '';
										echo $txt3.$err1.$err2;
									?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('電話番号')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--cust-tel">
								<dt class="p-form-unit__labels"><label for="form_cust-tel">電話番号</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('電話番号'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php
$txt1 = get_form_parts_value('メールアドレス');
$err1 = get_form_parts_error('メールアドレス');
if ($err1 || (!$err1 && $txt1 && $isCrearedRequire)) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--cust-mail">
								<dt class="p-form-unit__labels"><label for="form_cust-mail">メールアドレス</label><span class="__req">必須</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('メールアドレス'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('ご住所')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--cust-address">
								<dt class="p-form-unit__labels"><label for="form_p-form-unit--cust-address">ご住所</label><span class="__any">任意</span></dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('ご住所'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('住所と査定物件所在地')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--same-address">
								<dt class="p-form-unit__labels">住所と査定物件所在地</dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('住所と査定物件所在地'); ?>
								</dd>
							</dl>
<?php endif; ?>
<?php if (is_necessary_output_form_parts_area('プライバシーポリシー')) : ?>
							<dl class="p-form-unit p-form-unit--2col-pc p-form-unit--same-address">
								<dt class="p-form-unit__labels">プライバシーポリシー</dt>
								<dd class="p-form-unit__inputs">
									<?php echo get_form_parts_value_and_error('プライバシーポリシー'); ?>
								</dd>
							</dl>
<?php endif; ?>
						</div>



<?php if ($empty_flag == 1) : ?>
						<div class="p-forms-block__container mt:1.5 mt:.75/pc mt:2.5/pc pt:2/pc pb:1/pc">

							<div class="p-form-unit p-form-unit--button font:26 font:24/pc ls:.125em mt:2 mt:1/pc order:1 order:0/pc mx:auto mb:2 mb:1.5/pc">
								<a class="p-form-button p-form-button--arrow-l p-form-button--error-back" onclick="history.back();"><span class="pl:2 pr:2">入力画面に戻る</span></a>
							</div>

						</div>

<?php else: ?>
						<div class="p-forms-block__container p-forms-block__container--3 mt:1.5 mt:.75/pc mt:2.5/pc pt:2/pc pb:1/pc">

							<div class="p-form-unit p-form-unit--button font:14 font:18/pc ls:.125em pt:2 pt:0/pc mt:1.5 mt:0/pc order:1 order:0/pc w:60% w:80%/pc">
								<a class="p-form-button p-form-button--arrow-l p-form-button--back" onclick="history.back();">入力画面へ</a>
							</div>
							<div class="p-form-unit p-form-unit--button font:18 font:24/pc ls:.125em mt:1.5 mt:0/pc">
								<button type="submit" class="p-form-button p-form-button--arrow-r p-form-button--submit">送信する</button>
							</div>
						</div>

<?php endif; ?>

					</div>
				</form>

			</section>
			<!--/賃料査定フォーム -->

			<?php // デバッグ
				//print_r($form_parts_data);
			?>

		</main>

<?php
/* <!-- ▲ *********** 送信内容確認部　※編集は自己責任で ************ ▲--> */

//
// 送信内容表示部より後のhtml読み込み
//
readfile('./mail.php.footer.html');

/* <!-- ▼ Footerその他コンテンツなど　※編集可 ▼--> */

/* ▲▲▲送信確認画面のレイアウト　※オリジナルのデザインも適用可能▲▲▲　*/
}

if(($jumpPage == 0 && $sendmail == 1) || ($jumpPage == 0 && ($confirmDsp == 0 && $sendmail == 0))) {

/* ▼▼▼送信完了画面のレイアウト　編集可 ※送信完了後に指定のページに移動しない場合のみ表示▼▼▼　*/
/*** 未使用 ***/
?>
<!DOCTYPE HTML>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<meta name="format-detection" content="telephone=no">
<title>完了画面</title>
</head>
<body>
<div align="center">
<?php if($empty_flag == 1){ ?>
<h4>入力にエラーがあります。下記をご確認の上「戻る」ボタンにて修正をお願い致します。</h4>
<div style="color:red"><?php echo $errm; ?></div>
<br /><br /><input type="button" value=" 前画面に戻る " onClick="history.back()">
</div>
</body>
</html>
<?php }else{ ?>
送信ありがとうございました。<br />
送信は正常に完了しました。<br /><br />
<a href="<?php echo $site_top ;?>">トップページへ戻る&raquo;</a>
</div>
<?php copyright(); ?>
<!--  CV率を計測する場合ここにAnalyticsコードを貼り付け -->
</body>
</html>
<?php
/*** 未使用 ***/
/* ▲▲▲送信完了画面のレイアウト 編集可 ※送信完了後に指定のページに移動しない場合のみ表示▲▲▲　*/
  }
}
//確認画面無しの場合の表示、指定のページに移動する設定の場合、エラーチェックで問題が無ければ指定ページヘリダイレクト
else if(($jumpPage == 1 && $sendmail == 1) || $confirmDsp == 0) {
	if($empty_flag == 1){ ?>
<div align="center"><h4>入力にエラーがあります。下記をご確認の上「戻る」ボタンにて修正をお願い致します。</h4><div style="color:red"><?php echo $errm; ?></div><br /><br /><input type="button" value=" 前画面に戻る " onClick="history.back()"></div>
<?php
	}else{ header("Location: ".$thanksPage); }
}

// 以下の変更は知識のある方のみ自己責任でお願いします。

//----------------------------------------------------------------------
//  関数定義(START)
//----------------------------------------------------------------------
function checkMail($str){
	$mailaddress_array = explode('@',$str);
	if(preg_match("/^[\.!#%&\-_0-9a-zA-Z\?\/\+]+\@[!#%&\-_0-9a-zA-Z]+(\.[!#%&\-_0-9a-zA-Z]+)+$/", "$str") && count($mailaddress_array) ==2){
		return true;
	}else{
		return false;
	}
}
function h($string) {
	global $encode;
	return htmlspecialchars($string, ENT_QUOTES,$encode);
}
function sanitize($arr){
	if(is_array($arr)){
		return array_map('sanitize',$arr);
	}
	return str_replace("\0","",$arr);
}
//Shift-JISの場合に誤変換文字の置換関数
function sjisReplace($arr,$encode){
	foreach($arr as $key => $val){
		$key = str_replace('＼','ー',$key);
		$resArray[$key] = $val;
	}
	return $resArray;
}
//送信メールにPOSTデータをセットする関数
function postToMail($arr){
	global $hankaku,$hankaku_array;
	$resArray = '';
	foreach($arr as $key => $val) {
		$out = '';
		if(is_array($val)){
			foreach($val as $key02 => $item){
				//連結項目の処理
				if(is_array($item)){
					$out .= connect2val($item);
				}else{
					$out .= $item . ', ';
				}
			}
			$out = rtrim($out,', ');

		}else{ $out = $val; }//チェックボックス（配列）追記ここまで

		if (version_compare(PHP_VERSION, '5.1.0', '<=')) {//PHP5.1.0以下の場合のみ実行（7.4でget_magic_quotes_gpcが非推奨になったため）
			if(get_magic_quotes_gpc()) { $out = stripslashes($out); }
		}

		//全角→半角変換
		if($hankaku == 1){
			$out = zenkaku2hankaku($key,$out,$hankaku_array);
		}
		if($out != "confirm_submit" && $key != "httpReferer") {
			// 2025.12.値が空の行は省略する処理
			if (h($out)) {
				$resArray .= "".h($key)."： ".h($out)."\n";
			}
		}
	}
	return $resArray;
}
//確認画面の入力内容出力用関数
function confirmOutput($arr){
	global $hankaku,$hankaku_array,$useToken,$confirmDsp,$replaceStr;
	$html = '';
	foreach($arr as $key => $val) {
		$out = '';
		if(is_array($val)){
			foreach($val as $key02 => $item){
				//連結項目の処理
				if(is_array($item)){
					$out .= connect2val($item);
				}else{
					$out .= $item . ', ';
				}
			}
			$out = rtrim($out,', ');

		}else{ $out = $val; }//チェックボックス（配列）追記ここまで

		if (version_compare(PHP_VERSION, '5.1.0', '<=')) {//PHP5.1.0以下の場合のみ実行（7.4でget_magic_quotes_gpcが非推奨になったため）
			if(get_magic_quotes_gpc()) { $out = stripslashes($out); }
		}

		//全角→半角変換
		if($hankaku == 1){
			$out = zenkaku2hankaku($key,$out,$hankaku_array);
		}

		$out = nl2br(h($out));//※追記 改行コードを<br>タグに変換
		$key = h($key);
		$out = str_replace($replaceStr['before'], $replaceStr['after'], $out);//機種依存文字の置換処理

		$html .= "<tr><th>".$key."</th><td>".$out;
		$html .= '<input type="hidden" name="'.$key.'" value="'.str_replace(array("<br />","<br>"),"",$out).'" />';
		$html .= "</td></tr>\n";
	}
	//トークンをセット
	if($useToken == 1 && $confirmDsp == 1){
		$token = sha1(uniqid(mt_rand(), true));
		$_SESSION['mailform_token'] = $token;
		$html .= '<input type="hidden" name="mailform_token" value="'.$token.'" />';
	}

	return $html;
}

//全角→半角変換
function zenkaku2hankaku($key,$out,$hankaku_array){
	global $encode;
	if(is_array($hankaku_array) && function_exists('mb_convert_kana')){
		foreach($hankaku_array as $hankaku_array_val){
			if($key == $hankaku_array_val){
				$out = mb_convert_kana($out,'a',$encode);
			}
		}
	}
	return $out;
}
//配列連結の処理
function connect2val($arr){
	$out = '';
	foreach($arr as $key => $val){
		if($key === 0 || $val == ''){//配列が未記入（0）、または内容が空のの場合には連結文字を付加しない（型まで調べる必要あり）
			$key = '';
		}elseif(strpos($key,"円") !== false && $val != '' && preg_match("/^[0-9]+$/",$val)){
			$val = number_format($val);//金額の場合には3桁ごとにカンマを追加
		}
		$out .= $val . $key;
	}
	return $out;
}

//管理者宛送信メールヘッダ
function adminHeader($post_mail,$BccMail){
	global $from,$from_add;
	$header="From: ";
	if(!empty($post_mail) && $from_add == 1){
		$header .= mb_encode_mimeheader('"'.$post_mail.'"')." <".$from.">\n";
	}else{
		$header .= $from."\n";
	}
	if($BccMail != '') {
	  $header.="Bcc: $BccMail\n";
	}
	if(!empty($post_mail)) {
		$header.="Reply-To: ".$post_mail."\n";
	}
	$header.="Content-Type:text/plain;charset=iso-2022-jp\nX-Mailer: PHP/".phpversion();
	return $header;
}
//管理者宛送信メールボディ
function mailToAdmin($arr,$subject,$mailFooterDsp,$mailSignature,$encode,$confirmDsp){
	$adminBody="WOOC賃料査定ご請求サイト[ID:202501a]からメールが届きました\n\n";
	$adminBody .="――――――――――――――――――――\n\n";
	$adminBody.= postToMail($arr); //POSTデータを関数からセット
	$adminBody.="\n――――――――――――――――――――\n";
	$adminBody.="送信された日時：".date( "Y/m/d (D) H:i:s", time() )."\n";
	$adminBody.="送信者のIPアドレス：".@$_SERVER["REMOTE_ADDR"]."\n";
	$adminBody.="送信者のホスト名：".getHostByAddr(getenv('REMOTE_ADDR'))."\n";
	if($confirmDsp != 1){
		$adminBody.="問い合わせのページURL：".@$_SERVER['HTTP_REFERER']."\n";
	}else{
		$adminBody.="問い合わせのページURL：".@$arr['httpReferer']."\n";
	}
	if($mailFooterDsp == 1) $adminBody.= $mailSignature;
	return mb_convert_encoding($adminBody,"JIS",$encode);
}

//ユーザ宛送信メールヘッダ
function userHeader($refrom_name,$to,$encode){
	$reheader = "From: ";
	if(!empty($refrom_name)){
		$default_internal_encode = mb_internal_encoding();
		if($default_internal_encode != $encode){
			mb_internal_encoding($encode);
		}
		$reheader .= mb_encode_mimeheader($refrom_name)." <".$to.">\nReply-To: ".$to;
	}else{
		$reheader .= "$to\nReply-To: ".$to;
	}
	$reheader .= "\nContent-Type: text/plain;charset=iso-2022-jp\nX-Mailer: PHP/".phpversion();
	return $reheader;
}
//ユーザ宛送信メールボディ
function mailToUser($arr,$dsp_name,$remail_text,$mailFooterDsp,$mailSignature,$encode){
	$userBody = '';
	if(isset($arr[$dsp_name])) $userBody = h($arr[$dsp_name]). " 様\n";
	$userBody.= $remail_text;
	$userBody.="\n――――――――――――――――――――\n\n";
	$userBody.= postToMail($arr);//POSTデータを関数からセット
	$userBody.="\n――――――――――――――――――――\n\n";
	$userBody.="送信日時：".date( "Y/m/d (D) H:i:s", time() )."\n";
	if($mailFooterDsp == 1) $userBody.= $mailSignature;
	return mb_convert_encoding($userBody,"JIS",$encode);
}
//必須チェック関数
function requireCheck($require){
	global $form_parts_data;

	$res['errm'] = '';
	$res['empty_flag'] = 0;
	foreach($require as $requireVal){
		$existsFalg = '';
		foreach($_POST as $key => $val) {
			if($key == $requireVal) {

				//連結指定の項目（配列）のための必須チェック
				if(is_array($val)){
					$connectEmpty = 0;
					foreach($val as $kk => $vv){
						if(is_array($vv)){
							foreach($vv as $kk02 => $vv02){
								if($vv02 == ''){
									$connectEmpty++;
								}
							}
						}

					}
					if($connectEmpty > 0){
						$res['errm'] .= "<p class=\"error_messe\">【".h($key)."】は必須項目です。</p>\n";
						$res['empty_flag'] = 1;
						//
						if (isset($form_parts_data[h($key)])) {
							$form_parts_data[h($key)]['error'] = '必須項目です。';
						}
					}
				}
				//デフォルト必須チェック
				elseif($val == ''){
					$res['errm'] .= "<p class=\"error_messe\">【".h($key)."】は必須項目です。</p>\n";
					$res['empty_flag'] = 1;
					//
					if (isset($form_parts_data[h($key)])) {
						$form_parts_data[h($key)]['error'] = '必須項目です。';
					}
				}

				$existsFalg = 1;
				break;
			}

		}
		if($existsFalg != 1){
			$res['errm'] .= "<p class=\"error_messe\">【".$requireVal."】が未選択です。</p>\n";
			$res['empty_flag'] = 1;
			if (isset($form_parts_data[$requireVal])) {
				$form_parts_data[$requireVal]['error'] = '未設定です。';
			}
		}
	}

	return $res;
}
//リファラチェック
function refererCheck($Referer_check,$Referer_check_domain){
	if($Referer_check == 1 && !empty($Referer_check_domain)){
		if(strpos($_SERVER['HTTP_REFERER'],$Referer_check_domain) === false){
			return exit('<p align="center">リファラチェックエラー。フォームページのドメインとこのファイルのドメインが一致しません</p>');
		}
	}
}
function copyright(){
	echo '<a style="display:block;text-align:center;margin:15px 0;font-size:11px;color:#aaa;text-decoration:none" href="http://www.php-factory.net/" target="_blank">- PHP工房 -</a>';
}
// 2025.12追加
function is_necessary_output_form_parts_area($name) {
	global $form_parts_data;
	if (
		(isset($form_parts_data[$name]['value']) && $form_parts_data[$name]['value']) ||
		(isset($form_parts_data[$name]['error']) && $form_parts_data[$name]['error'])
	) {
		return true;
	}
	return false;
}
// 2025.12追加
function get_form_parts_value_and_error($name) {
	global $form_parts_data;
	$val = get_form_parts_value($name);
	$err = get_form_parts_error($name);
	if ($err) {
		$val = $val ? $val."<br>\n" : '';
		$err = '<span class="__error">'.$err.'</span><br>'."\n";
	}
	return $val.$err;
}
// 2025.12追加
function get_form_parts_value($name) {
	global $form_parts_data;
	return isset($form_parts_data[$name]['value']) ? h($form_parts_data[$name]['value']) : '';
}
// 2025.12追加
function get_form_parts_error($name) {
	global $form_parts_data;
	return isset($form_parts_data[$name]['error']) ? h($form_parts_data[$name]['error']) : '';
}


//----------------------------------------------------------------------
//  関数定義(END)
//----------------------------------------------------------------------
?>