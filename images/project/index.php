<?php
	require_once("commfunc.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?php ShowHeader(); ?>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/easy.js"></script>         
<script type="text/javascript" src="js/main.js"></script>
<style type="text/css">

html,body {
  height: 100%;
  margin: 0;
  padding: 0;
}
#outerMost {
  position: relative;
  min-height: 100%;
}



#greyOutPage {
  position: absolute; /* for IE5-6 */
  z-index: 9000;
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
  background-color: #000;
  filter:alpha(opacity=80); /* IE5.5+ */
  -moz-opacity:0.8; /* Gecko browsers including Netscape 6+ and Firefox */
  -khtml-opacity: 0.8; /* Safari 1.1-1.3 */
  opacity: 0.8; /* Netscape 7.2+, Firefox, Safari 2+, Opera 9 */
}

#greyOutPage a.close {

	position:relative;
	filter:alpha(opacity=100);
	opacity:1.0;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    display:inline;
}

/* Hide from IE5/Mac \*/
* html #outerMost {
  height: 100%;
}
* html #greyOutPage {
  left: auto;
  top: auto;
  width: 200%;
  height: 200%;
}
/* End hide */
</style>

</head>
<body>
<div id="top">
 <div id="page" style="height:1350px">
	<div id="banner" class=""></div>
	<?php DisplayNav(); ?>
     <div id="liquid-round" >
	 
        <div class="top"><span></span></div>
        <div class="center-content" style="height:1050px">
            <!-- CONTENT BEGIN -->
			<div ><img src="images/nav/nav1.jpg" width="120" height="26" alt="首頁" border="0" /></div>
			
			<div id="box" style="width:93%; float:left; margin-left:3px;  margin-right:10px; height:200px; margin-top:5px;">
				<div style="padding-top:5px; margin-left:-20px;"><img src="sg_newsiteslice_media/feature_title.jpg" width="207" height="34" alt="今日精選" border="0" /></div>
			
				<div style=" float:left; width:300px; margin-top:10px;">
				<span style= "float:left; width:100px;"><a href="http://programme.rthk.hk//rthk/tv/programme.php?name=tv/hkcc&d=2013-04-01&p=858&e=212968&m=episode" target="_blank"><img src="images/20130401d.jpg" width="90%"  alt="OUHK" border="1" /> </a></span>
				<span style="width:200px;  float:left; margin-top:-20px;"><p><a href="http://programme.rthk.hk//rthk/tv/programme.php?name=tv/hkcc&d=2013-04-01&p=858&e=212968&m=episode" target="_blank">鏗鏘集-蛻變時機 </a><br><span style="font-size:10pt;">2013-04-01</span><br><br><span style="font-size:10pt;">根據禁毒處最新公佈的統計數字，2012年整體呈報吸毒人數明顯減少，但隱蔽吸毒的情況持續惡化...</span></span>
				</div>
			
				<div style="margin-left: 20px; float:left; width:300px; margin-top:10px;">
				<span style= "float:left; width:100px;"><a href="http://www.youtube.com/v/4umNw_AmaUs&hl=en_US&fs=1" class="popup flash" rel="width:560;height:400"><img src="images/ouhk.jpg" width="90%"  alt="OUHK" border="1" /> </a></span>
				<span style="width:200px;  float:left; margin-top:-20px;"><p><a href="http://www.youtube.com/v/4umNw_AmaUs&hl=en_US&fs=1" class="popup flash" rel="width:560;height:400">OUHK-醫生分享系列：訴說情緒 解讀壓力</a><br><br><span style="font-size:10pt;">公開大學講座 - 精神科醫生李德誠分享如何減輕工作和進修帶來的壓力...</span></span>
				</div>
			
			<!--	<div style="margin-left: 20px;float:left; width:300px; margin-top:10px;">
				<span style= "float:left; width:100px;"><a href="http://blogcity.me/blog/list_blog_express.asp?f=VNYLTPH00098849" target="_parent"><img src="images/f2thumbs.jpg" width="80px" alt="Depression" border="1" /> </a></span>
				<span style="width:200px;  float:left; margin-top:-20px;"><p><a href="http://blogcity.me/blog/list_blog_express.asp?f=VNYLTPH00098849" target="_parent">
 李醫生Blog - 頭條網Blog City </a><br><br><span style="font-size:10pt;">李醫生網誌</span></span>
				</div> -->
						
				
				<div id="innerbox" style="margin-left: 10px;float:right; width:20%; ">
				<div style="padding-top:5px; margin-left:-20px;"><img src="sg_newsiteslice_media/bestbuy_title.jpg" width="155" height="29" alt="好書介紹" border="0" /></div>
			
				<span style= "float:left; width:100px; padding-top:10px;"><a href="collections.html" target="_parent"><img src="images/newbook.jpg" width="90%" alt="解讀抑鬱" border="1" /> </a></span>
				<span style= "float:left;  padding-top:10px;"><a href="collections.html" target="_parent">解讀抑鬱</a></span>
				<span style= "float:right;  padding-top:10px; font-size:8pt; width:70px;">李德誠醫生 著 </span>
				<span style= "float:right; padding-top:60px;"><a href="http://www.hkbookcity.com/showbook2.php?serial_no=115508" style="font-size:10pt;">立即購買</a></span>
				</div>
				
			</div>
				
			
				<div id="plain-round"   style="width:35%; float:left; ">
					<div class="ptop"><span></span></div>
					<div class="pcenter-content" style="font-size:12pt;">
						<p style="float:left;">
						
						<div style="float:left; width:100%; display:block; margin-top:10px;">
					    <span style= "float:left; width:100px;"><img src="images/aboutme_photo.jpg" width="70%"  alt="李德誠醫生" border="0" /></span>
						<span style= "float:left; "><p style="margin-left:10px; height:60px; font-size:13pt;"><b>李德誠<br> <span style="font-size:10pt">Dominic Tak Shing Lee</span></b></p></span>
						</div>
						<p style="margin-top:10px;"> 
						李德誠醫生為私人執業精神科專科醫生。</br>
						他於香港中文大學修讀醫科, 
						以頂級榮譽學位畢業。</br></p>
						<p>隨後, 他在劍橋大學專修精神科醫學,
						繼而於哈佛醫學院修讀社會醫學。</br>
						他曾任中文大學教授及哈佛大學社會醫學系講師。
						現時, 他是香港大學防止自殺研究中心之副總監。<br><br></p>
					
						<div id="notepad" style="padding-left:20px;width:290px; ">
			
						<p style="padding-top:50px; "><b><u>履歷簡介</u></b><br>
						香港中文大學醫學博士 MD </p>
						<p>香港中文大學內外全科醫學士 (榮譽) MBchB (Hons)</p>
						<p>英國皇家精神科醫學院院士 <br>MRCPsych (UK)</p>
				
						</div>
						
		
						<div style="font-size:10pt; margin-top:-20px; ">
							<p><img src="sg_newsiteslice_media/contact_title.jpg" width="271" height="39" alt="聯絡方法" border="0" /><hr style="height:1px; margin-top:-10px; border:0px; background-color:#BBB; color : #BBB;"></hr>
							<div style="margin-left:20px;">
								<table border="0" cellpadding="0">
									<tr>
									<td valign="top">地址 (Addr): <br> </td><td style="margin-left:10px;">香港中環遮打道10號太子大廈<br>1525室</td>
									</tr>
									<tr>
									<td colspan="2">
									<div>
									<span style="margin-left:82px;">Suite 1525 Prince's Building, </span><br>
									<span style="margin-left:82px;">10 Chater Road, Central, HK. </span></div>
									</td>
									<tr>
										<td>電話 (Tel) :</td>
										<td style="margin-left:10px;">2810 7198</td>
									</tr>
									<tr>
										<td>傳呼 (Pager) :</td>
										<td style="margin-left:10px;">9737 8089</td>
									</tr>
									<tr>
										<td>電郵 (Email):</td>
										<td style="margin-left:10px;"><a href="mailto:dominic.lee@mac.com" style="text-decoration:none;">dominic.lee@mac.com</a></td>
									</tr>
								</table>
							</div>
							</p>
						
						</div>
					</div>
					<div class="pbottom"><span></span></div>
				</div>

			
				<div id="grey-round"   style="width:63%; float:right;  margin-right:10px;">
					<div class="gtop"><span></span></div>
					<div class="gcenter-content">
				
						<img src="images/profile.jpg" width="99%" alt="李德誠醫生" border="1" />
						
					</div>
					<div class="gbottom"><span></span></div>
				</div>

				<div id="shadow-round"   style="width:63%; height:340px;  float:right; top:20px;margin-right:10px;  ">
					<div class="stop"><span></span></div>
					<div class="scenter-sidescroll" ><span>
				<div class="scenter-content-scrollbar" style="overflow-y:scroll;height:310px; width:88%;margin-top:-10px; overflow-x:hidden">
					
					<p><img src="sg_newsiteslice_media/star_title.jpg" width="271" height="39" alt="星級推介" border="0" /><hr style="height:1px; margin-top:-10px; border:0px; background-color:#BBB; color : #BBB;"></hr>
					<div style="margin-left:30px; ">
					<p>
					<span style= "float:right; width:100px;"><a href="http://hk.apple.nextmedia.com/supplement/retails/art/20110313/15069242" target="_blank"><img src="images/apple.jpg" width="90%"  alt="慳家醫生" border="1" /> </a></span>
					<span style="width:200px;  float:left; margin-top:-20px;"><p><a href="http://hk.apple.nextmedia.com/supplement/retails/art/20110313/15069242" target="_blank">家宅男女：慳家醫生　平煮減壓</a><br><span style="color:#999; font-size:10pt;float:l; margin-right:30px;">2012年03月13日</span><br><span style="font-size:10pt;">精神科醫生李德誠每天都要面對受盡心理困擾的病人，接收巨大的負能量，壓力可想而知。能醫者自醫，對於舒壓，他有一套毋須物質堆砌的方式，值得借鑑...</span></span>
			
					<p><br>
					
					
					<p>
				 	<a href="http://hk.apple.nextmedia.com/news/art/20120506/16311689" target="_blank">開心見誠：私家醫生的得與失</a><span style="color:#999; font-size:10pt;float:right; margin-right:30px;">2012年05月06日</span><br>離開大學及公家醫院的崗位，轉到私營市場當私家醫生，一轉眼已五年，當中的轉變實在不少，可謂有得有失。有得的是，離開了公營醫療架構，工作上少了，...<<a href="http://hk.apple.nextmedia.com/news/art/20120506/16311689" target="_blank">more</a>>				</p>
				<p><br>
				
                <a href="http://hk.apple.nextmedia.com/template/apple/art_main.php?iss_id=20110821&sec_id=4104&subsec_id=3626368&art_id=15542981&cat_id=15500641&coln_id=15500674" target="_blank">開心見誠：醫生的大喜日子</a><span style="color:#999; font-size:10pt;float:right; margin-right:30px;">2011年08月21日</span><br>立法會醫學界議員梁家騮醫生最近宣佈九月小登科，我有幸成為他的兄弟，分享他的喜悅。在參與婚禮的籌備過程中，令我想起在醫學院習醫時的一些軼事。...<<a href="http://hk.apple.nextmedia.com/template/apple/art_main.php?iss_id=20110821&sec_id=4104&subsec_id=3626368&art_id=15542981&cat_id=15500641&coln_id=15500674" target="_blank">more</a>>

				
				  </p>
				  
				  <p><br>
				
                <a href="http://hk.apple.nextmedia.com/news/art/20111002/15666301" target="_blank">開心見誠：大難不死記</a><span style="color:#999; font-size:10pt;float:right; margin-right:30px;">2011年10月02日</span><br>近日死因庭研訊一名中四男學生患有思覺失調的案件，引起媒體廣泛報道，令我想起昔日中學時期在九龍華仁書院的一件往事。中三那年有一天，與同學們在學校...<<a href="http://hk.apple.nextmedia.com/news/art/20111002/15666301" target="_blank">more</a>>

				
				  </p>
				<p style="float:right; font-size:10.7pt"><a href="http://hk.apple.nextmedia.com/apple/index/15500641" style="text-decoration:none;" target="_blank">>>>更多開心見誠專欄</a><br></p>
				  <br>  <br>
				  <p style="float:left; margin-top:20px;"><hr style="height:1px; margin-top:10px; border:0px; background-color:#BBB; color : #BBB;"></p>


				  	<div style="margin-left: 20px;float:left; width:300px; margin-top:10px;">
				<span style= "float:left; width:100px;"><a href="http://blogcity.me/blog/list_blog_express.asp?f=VNYLTPH00098849" target="_parent"><img src="images/f2thumbs.jpg" width="80px" alt="Depression" border="1" /> </a></span>
				<span style="width:200px;  float:left; margin-top:-20px;"><p><a href="http://blogcity.me/blog/list_blog_express.asp?f=VNYLTPH00098849" target="_parent">
 李醫生Blog - 頭條網Blog City </a><br><br><span style="font-size:10pt;">李醫生網誌</span></span>
				</div> 
				
				
				
				  <!-- ImageReady Slices (sidebar.psd) -->
				  <p style="float:left; margin-top:10px;">
				 
				 	<div style="margin-left: 20px;float:left; width:500px; margin-top:10px;">
				<span style= "float:left; width:100px;"><a href="project.html" target="_parent"><img src="images/project.jpg" width="90%" alt="Depression" border="1" /> </a></span>
				<span style="width:350px;  float:left; margin-top:-20px;"><p><a href="project.html" target="_parent">
China: Healing the Metaphorical Heart </a><br><br><span style="font-size:10pt;">HONG KONG—Dominic Lee declines an offer of chili sauce as he tucks into wonton soup and stir-fried greens. Over lunch at a bustling indoor market ...</span></span>
				</div>
					</p>
					</p>
						</div>
					</div>
					</span></div>
					<div class="sbottom"><span></span></div>
				</div>

				
		
            <!-- CONTENT END -->
        </div>
        <div class="bottom" ><span></span></div>
		
		
		
    </div>

	
	</div><!-- /top -->
	<?php DisplayFooter(); ?>
 </div><!-- /page -->


<!-- (sg_chau) -->
</body>
</html>