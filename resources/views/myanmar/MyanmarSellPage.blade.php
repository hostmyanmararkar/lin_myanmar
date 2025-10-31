@extends('layout/myanmarMaster')

@section('title', 'Sale Page')

@section('content')

	<style type="text/css">
		#myCard{
			transition: 0.3s;
		}
		#myCard:hover{
			box-shadow: 0px 0px 25px #000;
		}
		div, select, option, button{
			font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
		}
	</style>

	<div class="container mt-5 d-block d-sm-none">
		<button class="btn btn-danger w-100" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample" style="border-radius: 0px !important; font-size: 18px;">ရွာရန္နွိပ္ပါ&nbsp;&nbsp;<i class="fas fa-search"></i></button>
	</div>
	<div class="collapse d-sm-block" id="collapseExample">
		<div class="container mt-4 d-block">
			<div class="row">
				<div class="col-md-12">
					<form method="POST">
						{{csrf_field()}}
						<div class="row">
							<div class="col-md-3 mt-3">
								<h6 class="mb-3">တိုင္းႏွင့္ျပည္နယ္</h6>
								<select id="region" class="form-control" name="region" style="height: 50px;">
									<option>တိုင္းႏွင့္ျပည္နယ္ေရြးပါ...</option>
									<option value="Yangon">ရန္ကုန္တိုင္းေဒသႀကီး</option>
									<option value="Mandalay">မႏၱေလးတိုင္းေဒသႀကီး</option>
									<option value="Bago">ပဲခူးတိုင္းေဒသႀကီး</option>
									<option value="Ayeyarwady">ဧရာဝတီတိုင္းေဒသႀကီး</option>
									<option value="Magway">မေကြးတိုင္းေဒသႀကီး</option>
									<option value="Sagaing">စစ္ကိုင္းတိုင္းေဒသႀကီး</option>
									<option value="Tanintharyi">တနသၤာရီတိုင္းေဒသႀကီး</option>
									<option value="Shan">ရွမ္းျပည္နယ္</option>
									<option value="Kayin">ကရင္ျပည္နယ္</option>
									<option value="Mon">မြန္ျပည္နယ္</option>
									<option value="Rakhine">ရခိုင္ျပည္နယ္</option>
									<option value="Chin">ခ်င္းျပည္နယ္</option>
									<option value="Kachin">ကခ်င္ျပည္နယ္</option>
									<option value="Kayah">ကယားျပည္နယ္</option>
								</select>
							</div>
							<div class="col-md-3 mt-3">
								<h6 class="mb-3">ၿမိဳ ႔နယ္</h6>

								<select id="township" class="form-control" name="township" style="height: 50px;">
									<option>ၿမိဳ ႔နယ္ေရြးပါ...</option>
									<!-- Yangon Region (44) -->
									<option value="Lanmadaw">လမ္းမေတာ္</option>
									<option value="Latha">လသာ</option>
									<option value="Kyauktada">ေက်ာက္တံတား</option>
									<option value="Pabedan">ပန္းပဲတန္း</option>
									<option value="Pazundaung">ပုဇြန္ေတာင္</option>
									<option value="Ahlone">အလံု</option>
									<option value="Kyeemyindaing">ၾကည့္ျမင္တိုင္</option>
									<option value="Sanchaung">စမ္းေခ်ာင္း</option>
									<option value="Bahan">ဗဟန္း</option>
									<option value="Botahtaung">ဗိုလ္တေထာင္</option>
									<option value="Mingalartaungnyunt">မဂၤလာေတာင္ၫြန္႔</option>
									<option value="Tamwe">တာေမြ</option>
									<option value="Yankin">ရန္ကင္း</option>
									<option value="Dagon">ဒဂံု</option>
									<option value="DagonEast">ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း</option>
									<option value="DagonNorth">ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း</option>
									<option value="DagonSouth">ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း</option>
									<option value="DagonSeik">ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း</option>
									<option value="Kamaryut">ကမာရြတ္</option>
									<option value="Insein">အင္းစိန္</option>
									<option value="Hlaing">လိႈင္</option>
									<option value="Hlaingtharyar">လိႈင္သာယာ</option>
									<option value="Mayangon">မရမ္းကုန္း</option>
									<option value="Mingaladon">မဂၤလာဒံု</option>
									<option value="NorthOkkalapa">ေျမာက္ဥကၠလာပ</option>
									<option value="SouthOkkalapa">ေတာင္ဥကၠလာပ</option>
									<option value="Thingangyun">သဃၤန္းကၽြန္း</option>
									<option value="Thaketa">သာေကတ</option>
									<option value="Thanlyin">သံလ်င္</option>
									<option value="Dala">ဒလ</option>
									<option value="Dawbon">ေဒါပံု</option>
									<option value="Hmawbi">ေမွာ္ဘီ</option>
									<option value="Hlegu">လွည္းကူး</option>
									<option value="Htantabin">ထန္းတပင္</option>
									<option value="Kawhmu">ေကာ့မႉး</option>
									<option value="Kayan">ခရမ္း</option>
									<option value="Kungyangon">ကြမ္းၿခံကုန္း</option>
									<option value="Shwepyithar">ေရႊျပည္သာ</option>
									<option value="Taikkyi">တိုက္ႀကီး</option>
									<option value="Thongwa">သံုးခြ</option>
									<option value="Twantay">တြံ ႔ေတး</option>
									<option value="Kyauktan">ေက်ာက္တန္း</option>
									<option value="Seikgyikanaungto">ဆိပ္ႀကီးခေနာင္တို</option>
									<option value="PalaeMyothit">ပုလဲၿမိဳ ႔သစ္</option>


									<!-- Mandalay Region (36) -->
									<option value="AungMyayTharZan">ေအာင္ေျမသာဇံ</option>
									<option value="ChanAyeTharZan">ခ်မ္းေအးသာဇံ</option>
									<option value="MaharAungMyay">မဟာေအာင္ေျမ</option>
									<option value="ChanMyaTharSi">ခ်မ္းျမသာစည္</option>
									<option value="PyiGyiTanKon">ျပည္ႀကီးတံခြန္</option>
									<option value="Amarapura">အမရပူရ</option>
									<option value="PaTheinGyi">ပုသိမ္ႀကီး</option>
									<option value="NayPyiTaw">ေနျပည္ေတာ္</option>
									<option value="Pyinmana">ပ်ဥ္းမနား</option>
									<option value="Tatkon">တပ္ကုန္း</option>
									<option value="Lewe">လယ္ေဝး</option>
									<option value="Dekkhinathiri">ဒကၡိဏသီရိ</option>
									<option value="Ottarathiri">ဥတၱရသီရိ</option>
									<option value="Pobbathiri">ပုပၺသီရိ</option>
									<option value="Zabuthiri">ဇမၼူသီရိ</option>
									<option value="Zeyathiri">ေဇယ်ာသီရိ</option>
									<option value="PyinOoLwin">ျပင္ဦးလြင္</option>
									<option value="Madaya">မတၱရာ</option>
									<option value="Singu">စဥ့္ကူး</option>
									<option value="Thabeikkyin">သပိတ္က်င္း</option>
									<option value="Mogok">မိုးကုတ္</option>
									<option value="Kyaukpadaung">ေက်ာက္ပန္းေတာင္း</option>
									<option value="Kyaukse">ေက်ာက္ဆည္</option>
									<option value="Sintgaing">စဥ့္ကိုင္</option>
									<option value="Myittha">ျမစ္သား</option>
									<option value="TadaU">တံတားဦး</option>
									<option value="Myingyan">ျမင္းၿခံ</option>
									<option value="Thaungtha">ေတာင္သာ</option>
									<option value="Natogyi">ႏြားထိုးႀကီး</option>
									<option value="Nyaung-U">ေညာင္ဦး</option>
									<option value="Meiktila">မိတၳီလာ</option>
									<option value="Mahlaing">မလႈိင္</option>
									<option value="Thazi">သာစည္</option>
									<option value="Wundwin">ဝမ္းတြင္း</option>
									<option value="Pyawbwe">ေပ်ာ္ဘြယ္</option>
									<option value="Yamethin">ရမည္းသင္း</option>

									<!-- Bago Region (29) -->
									<option value="Bago">ပဲခူး</option>
									<option value="DaikU">ဒိုက္ဦး</option>
									<option value="Kawa">ကဝ</option>
									<option value="Thanatpin">သနပ္ပင္</option>
									<option value="Waw">ေဝါ</option>
									<option value="Nyaunglebin">ေညာင္ေလးပင္</option>
									<option value="Shwegyin">ေရႊက်င္</option>
									<option value="Pyay">ျပည္</option>
									<option value="Paukkaung">ေပါက္ေခါင္း</option>
									<option value="Thegon">သဲကုန္း</option>
									<option value="Shwedaung">ေရႊေတာင္</option>
									<option value="Padaung">ပန္းေတာင္း</option>
									<option value="Paungde">ေပါင္းတည္</option>
									<option value="Nattalin">နတ္တလင္း</option>
									<option value="Zigon">ဇီးကုန္း</option>
									<option value="Tharrawaddy">သာယာဝတီ</option>
									<option value="Gyobingauk">ႀကိဳ ႔ပင္ေကာက္</option>
									<option value="Letpadan">လက္ပံတန္း</option>
									<option value="Minhla">မင္းလွ</option>
									<option value="Monyo">မိုးညိဳ</option>
									<option value="Okpho">အုတ္ဖို</option>
									<option value="Taungoo">ေတာင္ငူ</option>
									<option value="Oktwin">အုတ္တြင္း</option>
									<option value="Tantabin">ထန္းတပင္</option>
									<option value="Yedashe">ေရတာရွည္</option>
									<option value="Pyu">ျဖဴ း</option>
									<option value="Kyauktaga">ေက်ာက္တံခါး</option>
									<option value="Kyaukkyi">ေက်ာက္ႀကီး</option>
									<option value="HpaYarGyi">ဘုရားႀကီး </option>

									<!-- Ayeyarwady Region (25) -->
									<option value="Bogale">ဘိုကေလး</option>
									<option value="Danubyu">ဓႏုျဖဴ</option>
									<option value="Einme">အိမ္မဲ</option>
									<option value="Hinthada">ဟသၤာတ</option>
									<option value="Ingapu">အဂၤပူ</option>
									<option value="Kangyidaunt">ကန္ႀကီးေထာင့္</option>
									<option value="Kyaiklat">က်ိဳက္လတ္</option>
									<option value="Kyangin">ႀကံခင္း</option>
									<option value="Kyaunggon">ေက်ာင္းကုန္း</option>
									<option value="Kyonpyaw">က်ံဳေပ်ာ္</option>
									<option value="Labutta">လပြတၱာ</option>
									<option value="Lemyethna">ေလးမ်က္ႏွာ</option>
									<option value="Maubin">မအူပင္</option>
									<option value="Mawlamyinegyun">ေမာ္လၿမိဳင္ကၽြန္း</option>
									<option value="Myanaung">ျမန္ေအာင္</option>
									<option value="Myaungmya">ေျမာင္းျမ</option>
									<option value="Ngapudaw">ငပုေတာ</option>
									<option value="Nyaungdon">ေညာင္တုန္း</option>
									<option value="Pantanaw">ပန္းတေနာ္</option>
									<option value="Pathein">ပုသိမ္</option>
									<option value="Pyapon">ဖ်ာပံု</option>
									<option value="Thabaung">သာေပါင္း</option>
									<option value="Wakema">ဝါးခယ္မ</option>
									<option value="Yegyi">ေရၾကည္</option>
									<option value="Zalun">ဇလြန္</option>

									<!-- Magway Region (25)  -->
									<option value="Aunglan">ေအာင္လံ</option>
									<option value="Chauk">ေခ်ာက္</option>
									<option value="Gangaw">ဂန္႔ေဂါ</option>
									<option value="Kamma">ကံမ</option>
									<option value="Magway">မေကြး</option>
									<option value="Minbu">မင္းဘူး</option>
									<option value="Mindon">မင္းတုန္း</option>
									<option value="Minhla">မင္းလွ</option>
									<option value="Myaing">ၿမိဳင္</option>
									<option value="Myothit">ၿမိဳ ႔သစ္</option>
									<option value="Natmauk">နတ္ေမာက္</option>
									<option value="Ngape">ငဖဲ</option>
									<option value="Pakokku">ပခုကၠဴ</option>
									<option value="Pauk">ေပါက္</option>
									<option value="Pwintbyu">ပြင့္ျဖဴ</option>
									<option value="Salin">စလင္း</option>
									<option value="Saw">ေဆာ</option>
									<option value="Seikphyu">ဆိပ္ျဖဴ</option>
									<option value="Sidoktaya">ေစတုတၱရာ</option>
									<option value="Sinbaungwe">ဆင္ေပါင္ဝဲ</option>
									<option value="Taungdwingyi">ေတာင္တြင္းႀကီး</option>
									<option value="Thayet">သရပ္</option>
									<option value="Tilin">ထီးလင္း</option>
									<option value="Yenangyaung">ေရနံေခ်ာင္း</option>
									<option value="Yesagyo">ေရစႀကိဳ</option>

									<!-- Sagaing Region (36) -->
									<option value="Sagaing">စစ္ကိုင္း</option>
									<option value="Monywa">မံုရြာ</option>
									<option value="Shwebo">ေရႊဘို</option>
									<option value="Tabayin">ဒီပဲယင္း</option>
									<option value="Katha">ကသာ</option>
									<option value="Ayadaw">အရာေတာ္</option>
									<option value="Banmauk">ဗန္းေမာက္</option>
									<option value="Budalin">မုတလင္</option>
									<option value="ChaungU">ေခ်ာင္ဦး</option>
									<option value="Hkamti">ခႏၱီး</option>
									<option value="Homalin">ဟုမၼလင္း</option>
									<option value="Indaw">အင္းေတာ္</option>
									<option value="Kale">ကေလး</option>
									<option value="Kalewa">ကေလးဝ</option>
									<option value="kanbalu">ကန္႔ဘလူ</option>
									<option value="Kani">ကနီး</option>
									<option value="Kawlin">ေကာလင္း</option>
									<option value="KhinU">ခင္ဦး</option>
									<option value="Kyunhla">ကၽြန္းလွ</option>
									<option value="Lahe">လဟယ္</option>
									<option value="Mawlaik">ေမာ္လိုက္</option>
									<option value="Mingin">မင္းကင္း</option>
									<option value="Myaung">ၿမိဳင္</option>
									<option value="Myinmu">ျမင္းမူ</option>
									<option value="Nanyun">နန္းယြန္း</option>
									<option value="Pale">ပုလဲ</option>
									<option value="Paungbyin">ေဖာင္းျပင္</option>
									<option value="Pinlebu">ပင္လယ္ဘူး</option>
									<option value="Salingyi">ဆားလင္းႀကီး</option>
									<option value="Tamu">တမူး</option>
									<option value="Taze">တန္႔ဆည္</option>
									<option value="Tigyaing">ထီးခ်ိဳင့္</option>
									<option value="Wetlet">ဝက္လက္</option>
									<option value="Wuntho">ဝန္းသို</option>
									<option value="YeU">ေရဦး</option>
									<option value="Yinmabin">ယင္းမာပင္</option>

									<!-- Tanintharyi Region (9) -->
									<option value="Dawei">ထားဝယ္</option>
									<option value="Kawthoung">ေကာ့ေသာင္း</option>
									<option value="Myeik">ၿမိတ္</option>
									<option value="Bokpyin">ဘုတ္ျပင္း</option>
									<option value="Kyunsu">ကၽြန္းစု</option>
									<option value="Palaw">ပူေလာ</option>
									<option value="Tanintharyi">တနသၤာရီ</option>
									<option value="Thayetchaung">သရက္ေခ်ာင္း</option>
									<option value="Yebyu">ေရျဖဴ</option>

									<!-- Shan State (53) -->
									<option value="Taunggyi">ေတာင္ႀကီး</option>
									<option value="Kengtung">က်ိဳင္းတံု</option>
									<option value="Tachileik">တာခ်ီလိတ္</option>
									<option value="Hsipaw">သီေပါ</option>
									<option value="Kyuakme">ေက်ာက္မဲ</option>
									<option value="Lashio">လား႐ႈိး</option>
									<option value="Muse">မူဆယ္</option>
									<option value="Nawnghkio">ေနာင္ခ်ိဳ</option>
									<option value="Hopong">ဟိုပံုး</option>
									<option value="Kalaw">ကေလာ</option>
									<option value="Loilen">လိြဳင္လင္</option>
									<option value="Nyaungshwe">ေညာင္ေရႊ</option>
									<option value="Pindaya">ပင္းတယ</option>
									<option value="Pinlaung">ပင္ေလာင္း</option>
									<option value="Matman">မက္မန္း</option>
									<option value="Monghpyak">မိုင္းျဖတ္</option>
									<option value="Monghsat">မိုင္းဆတ္</option>
									<option value="Mongkhet">မိုင္းခတ္</option>
									<option value="Mongla">မိုင္းလား</option>
									<option value="Mongping">မိုင္းျပင္း</option>
									<option value="Mongton">မိုင္းတုန္း</option>
									<option value="Mongyang">မိုင္းယန္း</option>
									<option value="Mongyawng">မိုင္းေယာင္း</option>
									<option value="Hopang">ဟိုပန္</option>
									<option value="Hseni">သိႏၷီ</option>
									<option value="Konkyan">ကုန္းၾကမ္း</option>
									<option value="Kunlong">ကြမ္းလံု</option>
									<option value="Kutkai">ကြတ္ခိုင္</option>
									<option value="Laukkaing">ေလာက္ကိုင္</option>
									<option value="Mabein">မဘိန္း</option>
									<option value="Mongmao">မိုင္းေမာ</option>
									<option value="Mongmit">မိုးမိတ္</option>
									<option value="Mongyai">မိုင္းရယ္</option>
									<option value="Namhsan">နမ့္ဆန္</option>
									<option value="Namtu">နမၼတူ</option>
									<option value="Nanhkan">နမ့္ခမ္း</option>
									<option value="Pangsang">ပန္ဆန္း</option>
									<option value="Pangwaun">ပန္ဝိုင္</option>
									<option value="Tangyan">တန္႔ယန္း</option>
									<option value="Hsihseng">ဆီဆိုင္</option>
									<option value="Kunhing">ကြန္ဟိန္း</option>
									<option value="Kyethi">ေက်းသီး</option>
									<option value="Laihka">လဲခ်ား</option>
									<option value="Langkho">လင္းေခး</option>
									<option value="Lawksawk">ရပ္ေစာက္</option>
									<option value="Mawkmai">ေမာက္မယ္</option>
									<option value="Monghsu">မိုင္း႐ႈး</option>
									<option value="Mongkaung">မိုင္းေကာင္း</option>
									<option value="Mongnai">မိုးနဲ</option>
									<option value="Mongpan">မိုင္းပန္</option>
									<option value="Nansang">နမ့္စန္</option>
									<option value="Pekon">ဖယ္ခံု</option>
									<option value="Ywangan">ရြာငံ</option>

									<!-- Kayin State (7) -->
									<option value="HpaAn">ဘားအံ</option>
									<option value="Kawkareik">ေကာ့ကရိတ္</option>
									<option value="Myawaddy">ျမဝတီ</option>
									<option value="Thandaung">သံေတာင္</option>
									<option value="Hlaingbwe">လိႈင္းဘြဲ ႔</option>
									<option value="Hpapun">ဖာပြန္</option>
									<option value="KyainSeikgyi">ၾကာအင္းဆိပ္ႀကီး</option>

									<!-- Mon State (10) -->
									<option value="Kyaikto">က်ိဳက္ထို</option>
									<option value="Mawlamyine">ေမာ္လၿမိဳင္</option>
									<option value="Thaton">သထံု</option>
									<option value="Bilin">ဘီးလင္း</option>
									<option value="Chaungzon">ေခ်ာင္းဆံု</option>
									<option value="Kyaikmaraw">က်ိဳက္မေရာ</option>
									<option value="Mudon">မုဒံု</option>
									<option value="Paung">ေပါင္</option>
									<option value="Thanbyuzayat">သံျဖဴဇရပ္</option>
									<option value="Ye">ေရး</option>

									<!-- Rakhine State (17) -->
									<option value="Sittwe">စစ္ေတြ</option>
									<option value="Thandwe">သံတြဲ</option>
									<option value="Toungup">ေတာင္ကုတ္</option>
									<option value="Ann">အမ္း</option>
									<option value="Buthidaung">ဘူးသီးေတာင္</option>
									<option value="Gwa">ဂြ</option>
									<option value="Kyaukpyu">ေက်ာက္ျဖဴ</option>
									<option value="Kyauktaw">ေက်ာက္ေတာ္</option>
									<option value="Maungdaw">ေမာင္ေတာ</option>
									<option value="Minbya">မင္းျပား</option>
									<option value="MraukU">ေျမာက္ဦး</option>
									<option value="Munaung">မာန္ေအာင္</option>
									<option value="Myebon">ေျမပံု</option>
									<option value="Pauktaw">ေပါက္ေတာ</option>
									<option value="Ponnagyun">ပုဏၰားကၽြန္း</option>
									<option value="Ramree">ရမ္းၿဗဲ</option>
									<option value="Rathedaung">ရေသ့ေတာင္</option>

									<!-- Chin State (9) -->
									<option value="Hakha">ဟားခါး</option>
									<option value="Mindat">မင္းတပ္</option>
									<option value="Falam">ဖလန္း</option>
									<option value="Htantlang">ထန္တလန္</option>
									<option value="Kanpetlet">ကန္ပက္လက္</option>
									<option value="Madupi">မတူပီ</option>
									<option value="Paletwa">ပလက္ဝ</option>
									<option value="Tiddim">တီးတိန္</option>
									<option value="Tonzang">တြမ္းဇံ</option>

									<!-- Kachin State (17) -->
									<option value="Myitkyina">ျမစ္ႀကီးနား</option>
									<option value="PutaO">ပူတာအို</option>
									<option value="Bhamo">ဗန္းေမာ္</option>
									<option value="Hpakan">ဖားကန္႔</option>
									<option value="Mogaung">မိုးေကာင္း</option>
									<option value="Mohnyin">မိုးၫွင္း</option>
									<option value="Momauk">မိုးေမာက္</option>
									<option value="Shwegu">ေရႊကူ</option>
									<option value="Injangyang">အင္ဂ်န္းယန္</option>
									<option value="Kawnglanghpu">ေခါင္လံဖူး</option>
									<option value="Machanbaw">မခ်မ္းေဘာ</option>
									<option value="Mansi">မံစီ</option>
									<option value="Nogmung">ေနာင္မြန္း</option>
									<option value="Sumprabum">ဆြမ္ပရာဘြမ္</option>
									<option value="Tanai">တႏိုင္း</option>
									<option value="Tsawlaw">ေဆာ့ေလာ္</option>
									<option value="Waingmaw">ဝိုင္းေမာ္</option>

									<!-- Kayah State (7) -->
									<option value="Loikaw">လိြဳင္ေကာ္</option>
									<option value="Bawlakhe">ေဘာလခဲ</option>
									<option value="Demoso">ဒီေမာဆို</option>
									<option value="Hpasawng">ဖားေဆာင္း</option>
									<option value="Hpruso">ဖ႐ႈးဆိုး</option>
									<option value="Mese">မယ္ဆဲ့</option>
									<option value="Shadaw">ရွားေတာ</option>
								</select>
							</div>
							<div class="col-md-3 mt-3">
								<h6 class="mb-3">ေဈ းနှုန္း (က်ပ္)</h6>
								<select class="form-control" name="price" style="height: 50px;">
									<option value="100-300">သိန္း ၁၀၀ မွ သိန္း ၃၀၀ ထိ</option>
									<option value="300-600">သိန္း ၃၀၀ မွ သိန္း ၆၀၀ ထိ</option>
									<option value="600-1000">သိန္း ၆၀၀ မွ သိန္း ၁၀၀၀ ထိ</option>
									<option value="1000-2000">သိန္း ၁၀၀၀ မွ သိန္း ၂၀၀၀ ထိ</option>
									<option value="2000-3000">သိန္း ၂၀၀၀ မွ သိန္း ၃၀၀၀ ထိ</option>
									<option value="6000-10000">က်ပ္သိန္း ၆၀၀၀ မွ ၁၀,၀၀၀ အတြင္း</option>
									<option value="10000-15000">က်ပ္သိန္း ၁၀,၀၀၀ မွ ၁၅,၀၀၀ အတြင္း</option>
									<option value="15000-20000">က်ပ္သိန္း ၁၅,၀၀၀ မွ ၂၀,၀၀၀ အတြင္း</option>
									<option value="20000-25000">က်ပ္သိန္း ၂၀,၀၀၀ မွ ၂၅,၀၀၀ အတြင္း</option>
									<option value="25000-30000">က်ပ္သိန္း ၂၅,၀၀၀ မွ ၃၀,၀၀၀ အတြင္း</option>
									<option value="30000">က်ပ္သိန္း ၃၀,၀၀၀ အထက္</option>
								</select>
							</div>
							<div class="col-md-2 mt-3">
								<h6 class="mb-3">အမ်ိဳးအစား</h6>
								<select class="form-control" name="type" style="height: 50px;">
									<option value="Apartment">တိုက္ခန္း</option>
							    	<option value="Condo">ကြန္ဒို</option>
							    	<option value="House">လံုးခ်င္းအိမ္</option>
							    	<option value="Land">ေျမကြက္ ၊ ျခံကြက္</option>
							    	<option value="Office">ရုံးခန္း</option>
							    	<option value="Shop">ဆိုင္ခန္း</option>
							    	<option value="Industry">စက္မှုဇုန္ ၊ ဂိုေဒါင္</option>
							    	<option value="Others">အျခား</option>
								</select>
							</div>
							<div class="col-md-1 mt-3">
								<h6 class="mb-3" style="color: #fff;">.</h6>
								<button class="btn btn-dark" style="height: 50px;">ရွာရန္</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	

	<div class="container-fluid mt-5">
        @if(!session('pp'))
			<h2 class="text-secondary">ေျကာ္ျငာအားလံုး</h2>
	    	<hr class="bg-dark">
	    @endif
	    <div class="mb-4 mt-5 d-none" style="background: #000; padding: 50px;" align="center">
			<h1 class="text-white">Advertisement Area</h1>
		</div>
		<div class="row mt-2">
			<div class="col-md-10">
			@if(!session('normal'))
	            @if(!session('specialPost'))
					@foreach($specialPost as $post)
						<a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-10" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img></div>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
						            		</div>
						            @endif
							        <div class="col-md-6">
							           	<div class="card-body">
								            <b><span class="card-title" style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
                                            <br><br>
                                            
                                            <span>
								            	<!-- Yangon's Townships -->
								            	<!-- Yangon Region (44) -->


								            	@if($post->township == 'Lanmadaw')
								            		လမ္းမေတာ္
								            	@endif

								            	@if($post->township == 'Latha')
								            		လသာ
								            	@endif

								            	@if($post->township == 'Kyauktada')
								            		ေက်ာက္တံတား
								            	@endif

								            	@if($post->township == 'Pabedan')
								            		ပန္းပဲတန္း
								            	@endif

								            	@if($post->township == 'Pazundaung')
								            		ပုဇြန္ေတာင္
								            	@endif

								            	@if($post->township == 'Ahlone')
								            		အလံု
								            	@endif

								            	@if($post->township == 'Kyeemyindaing')
								            		ၾကည့္ျမင္တိုင္
								            	@endif

								            	@if($post->township == 'Sanchaung')
								            		စမ္းေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Bahan')
								            		ဗဟန္း
								            	@endif

								            	@if($post->township == 'Botahtaung')
								            		ဗိုလ္တေထာင္
								            	@endif

								            	@if($post->township == 'Mingalartaungnyunt')
								            		မဂၤလာေတာင္ၫြန္႔
								            	@endif

								            	@if($post->township == 'Tamwe')
								            		တာေမြ
								            	@endif

								            	@if($post->township == 'Yankin')
								            		ရန္ကင္း
								            	@endif

								            	@if($post->township == 'Dagon')
								            		ဒဂံု
								            	@endif

								            	@if($post->township == 'DagonEast')
								            		ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonNorth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSouth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSeik')
								            		ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း
								            	@endif

								            	@if($post->township == 'Kamaryut')
								            		ကမာရြတ္
								            	@endif

								            	@if($post->township == 'Insein')
								            		အင္းစိန္
								            	@endif

								            	@if($post->township == 'Hlaing')
								            		လိႈင္
								            	@endif

								            	@if($post->township == 'Hlaingtharyar')
								            		လိႈင္သာယာ
								            	@endif

								            	@if($post->township == 'Mayangon')
								            		မရမ္းကုန္း
								            	@endif

								            	@if($post->township == 'Mingaladon')
								            		မဂၤလာဒံု
								            	@endif

								            	@if($post->township == 'NorthOkkalapa')
								            		ေျမာက္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'SouthOkkalapa')
								            		ေတာင္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'Thingangyun')
								            		သဃၤန္းကၽြန္း
								            	@endif

								            	@if($post->township == 'Thaketa')
								            		သာေကတ
								            	@endif

								            	@if($post->township == 'Thanlyin')
								            		သံလ်င္
								            	@endif

								            	@if($post->township == 'Dala')
								            		ဒလ
								            	@endif

								            	@if($post->township == 'Dawbon')
								            		ေဒါပံု
								            	@endif

								            	@if($post->township == 'Hmawbi')
								            		ေမွာ္ဘီ
								            	@endif

								            	@if($post->township == 'Hlegu')
								            		လွည္းကူး
								            	@endif

								            	@if($post->township == 'Htantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Kawhmu')
								            		ေကာ့မႉး
								            	@endif

								            	@if($post->township == 'Kayan')
								            		ခရမ္း
								            	@endif

								            	@if($post->township == 'Kungyangon')
								            		ကြမ္းၿခံကုန္း
								            	@endif

								            	@if($post->township == 'Shwepyithar')
								            		ေရႊျပည္သာ
								            	@endif

								            	@if($post->township == 'Taikkyi')
								            		တိုက္ႀကီး
								            	@endif

								            	@if($post->township == 'Thongwa')
								            		သံုးခြ
								            	@endif

								            	@if($post->township == 'Twantay')
								            		တြံ ႔ေတး
								            	@endif

								            	@if($post->township == 'Kyauktan')
								            		ေက်ာက္တန္း
								            	@endif

								            	@if($post->township == 'Seikgyikanaungto')
								            		ဆိပ္ႀကီးခေနာင္တို
								            	@endif

								            	@if($post->township == 'PalaeMyothit')
								            		ပုလဲၿမိဳ ႔သစ္
								            	@endif


								            	<!-- Mandalay's Townships -->
								            	<!-- Mandalay Region (36) -->


								            	@if($post->township == 'AungMyayTharZan')
								            		ေအာင္ေျမသာဇံ
								            	@endif

								            	@if($post->township == 'ChanAyeTharZan')
								            		ခ်မ္းေအးသာဇံ
								            	@endif

								            	@if($post->township == 'MaharAungMyay')
								            		မဟာေအာင္ေျမ
								            	@endif

								            	@if($post->township == 'ChanMyaTharSi')
								            		ခ်မ္းျမသာစည္
								            	@endif

								            	@if($post->township == 'PyiGyiTanKon')
								            		ျပည္ႀကီးတံခြန္
								            	@endif

								            	@if($post->township == 'Amarapura')
								            		အမရပူရ
								            	@endif

								            	@if($post->township == 'PaTheinGyi')
								            		ပုသိမ္ႀကီး
								            	@endif

								            	@if($post->township == 'NayPyiTaw')
								            		ေနျပည္ေတာ္
								            	@endif

								            	@if($post->township == 'Pyinmana')
								            		ပ်ဥ္းမနား
								            	@endif

								            	@if($post->township == 'Tatkon')
								            		တပ္ကုန္း
								            	@endif

								            	@if($post->township == 'Lewe')
								            		လယ္ေဝး
								            	@endif

								            	@if($post->township == 'Dekkhinathiri')
								            		ဒကၡိဏသီရိ
								            	@endif

								            	@if($post->township == 'Ottarathiri')
								            		ဥတၱရသီရိ
								            	@endif

								            	@if($post->township == 'Pobbathiri')
								            		ပုပၺသီရိ
								            	@endif

								            	@if($post->township == 'Zabuthiri')
								            		ဇမၼူသီရိ
								            	@endif

								            	@if($post->township == 'Zeyathiri')
								            		ေဇယ်ာသီရိ
								            	@endif

								            	@if($post->township == 'PyinOoLwin')
								            		ျပင္ဦးလြင္
								            	@endif

								            	@if($post->township == 'Madaya')
								            		မတၱရာ
								            	@endif

								            	@if($post->township == 'Singu')
								            		စဥ့္ကူး
								            	@endif

								            	@if($post->township == 'Thabeikkyin')
								            		သပိတ္က်င္း
								            	@endif

								            	@if($post->township == 'Mogok')
								            		မိုးကုတ္
								            	@endif

								            	@if($post->township == 'Kyaukpadaung')
								            		ေက်ာက္ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Kyaukse')
								            		ေက်ာက္ဆည္
								            	@endif

								            	@if($post->township == 'Sintgaing')
								            		စဥ့္ကိုင္
								            	@endif

								            	@if($post->township == 'Myittha')
								            		ျမစ္သား
								            	@endif

								            	@if($post->township == 'TadaU')
								            		တံတားဦး
								            	@endif

								            	@if($post->township == 'Myingyan')
								            		ျမင္းၿခံ
								            	@endif

								            	@if($post->township == 'Thaungtha')
								            		ေတာင္သာ
								            	@endif

								            	@if($post->township == 'Natogyi')
								            		ႏြားထိုးႀကီး
								            	@endif

								            	@if($post->township == 'Nyaung-U')
								            		ေညာင္ဦး
								            	@endif

								            	@if($post->township == 'Meiktila')
								            		မိတၳီလာ
								            	@endif

								            	@if($post->township == 'Mahlaing')
								            		မလႈိင္
								            	@endif

								            	@if($post->township == 'Thazi')
								            		သာစည္
								            	@endif

								            	@if($post->township == 'Wundwin')
								            		ဝမ္းတြင္း
								            	@endif

								            	@if($post->township == 'Pyawbwe')
								            		ေပ်ာ္ဘြယ္
								            	@endif

								            	@if($post->township == 'Yamethin')
								            		ရမည္းသင္း
								            	@endif


								            	<!-- Bago's Townships -->
								            	<!-- Bago Region (29) -->


								            	@if($post->township == 'Bago')
								            		ပဲခူး
								            	@endif

								            	@if($post->township == 'DaikU')
								            		ဒိုက္ဦး
								            	@endif

								            	@if($post->township == 'Kawa')
								            		ကဝ
								            	@endif

								            	@if($post->township == 'Thanatpin')
								            		သနပ္ပင္
								            	@endif

								            	@if($post->township == 'Waw')
								            		ေဝါ
								            	@endif

								            	@if($post->township == 'Nyaunglebin')
								            		ေညာင္ေလးပင္
								            	@endif

								            	@if($post->township == 'Shwegyin')
								            		ေရႊက်င္
								            	@endif

								            	@if($post->township == 'Pyay')
								            		ျပည္
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Thegon')
								            		သဲကုန္း
								            	@endif

								            	@if($post->township == 'Shwedaung')
								            		ေရႊေတာင္
								            	@endif

								            	@if($post->township == 'Padaung')
								            		ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Paungde')
								            		ေပါင္းတည္
								            	@endif

								            	@if($post->township == 'Nattalin')
								            		နတ္တလင္း
								            	@endif

								            	@if($post->township == 'Zigon')
								            		ဇီးကုန္း
								            	@endif

								            	@if($post->township == 'Tharrawaddy')
								            		သာယာဝတီ
								            	@endif

								            	@if($post->township == 'Gyobingauk')
								            		ႀကိဳ ႔ပင္ေကာက္
								            	@endif

								            	@if($post->township == 'Letpadan')
								            		လက္ပံတန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Monyo')
								            		မိုးညိဳ
								            	@endif

								            	@if($post->township == 'Okpho')
								            		အုတ္ဖို
								            	@endif

								            	@if($post->township == 'Taungoo')
								            		ေတာင္ငူ
								            	@endif

								            	@if($post->township == 'Oktwin')
								            		အုတ္တြင္း
								            	@endif

								            	@if($post->township == 'Tantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Yedashe')
								            		ေရတာရွည္
								            	@endif

								            	@if($post->township == 'Pyu')
								            		ျဖဴ း
								            	@endif

								            	@if($post->township == 'Kyauktaga')
								            		ေက်ာက္တံခါး
								            	@endif

								            	@if($post->township == 'Kyaukkyi')
								            		ေက်ာက္ႀကီး
								            	@endif

								            	@if($post->township == 'HpaYarGyi')
								            		ဘုရားႀကီး
								            	@endif


								            	<!-- Ayeyarwady's Townships -->
								            	<!-- Ayeyarwady Region (25) -->


								            	@if($post->township == 'Bogale')
								            		ဘိုကေလး
								            	@endif

								            	@if($post->township == 'Danubyu')
								            		ဓႏုျဖဴ
								            	@endif

								            	@if($post->township == 'Einme')
								            		အိမ္မဲ
								            	@endif

								            	@if($post->township == 'Hinthada')
								            		ဟသၤာတ
								            	@endif

								            	@if($post->township == 'Ingapu')
								            		အဂၤပူ
								            	@endif

								            	@if($post->township == 'Kangyidaunt')
								            		ကန္ႀကီးေထာင့္
								            	@endif

								            	@if($post->township == 'Kyaiklat')
								            		က်ိဳက္လတ္
								            	@endif

								            	@if($post->township == 'Kyangin')
								            		ႀကံခင္း
								            	@endif

								            	@if($post->township == 'Kyaunggon')
								            		ေက်ာင္းကုန္း
								            	@endif

								            	@if($post->township == 'Kyonpyaw')
								            		က်ံဳေပ်ာ္
								            	@endif

								            	@if($post->township == 'Labutta')
								            		လပြတၱာ
								            	@endif

								            	@if($post->township == 'Lemyethna')
								            		ေလးမ်က္ႏွာ
								            	@endif

								            	@if($post->township == 'Maubin')
								            		မအူပင္
								            	@endif

								            	@if($post->township == 'Mawlamyinegyun')
								            		ေမာ္လၿမိဳင္ကၽြန္း
								            	@endif

								            	@if($post->township == 'Myanaung')
								            		ျမန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myaungmya')
								            		ေျမာင္းျမ
								            	@endif

								            	@if($post->township == 'Ngapudaw')
								            		ငပုေတာ
								            	@endif

								            	@if($post->township == 'Nyaungdon')
								            		ေညာင္တုန္း
								            	@endif

								            	@if($post->township == 'Pantanaw')
								            		ပန္းတေနာ္
								            	@endif

								            	@if($post->township == 'Pathein')
								            		ပုသိမ္
								            	@endif

								            	@if($post->township == 'Pyapon')
								            		ဖ်ာပံု
								            	@endif

								            	@if($post->township == 'Thabaung')
								            		သာေပါင္း
								            	@endif

								            	@if($post->township == 'Wakema')
								            		ဝါးခယ္မ
								            	@endif

								            	@if($post->township == 'Yegyi')
								            		ေရၾကည္
								            	@endif

								            	@if($post->township == 'Zalun')
								            		ဇလြန္
								            	@endif


								            	<!-- Magway's Townships -->
								            	<!-- Magway Region (25) -->


								            	@if($post->township == 'Aunglan')
								            		ေအာင္လံ
								            	@endif

								            	@if($post->township == 'Chauk')
								            		ေခ်ာက္
								            	@endif

								            	@if($post->township == 'Gangaw')
								            		ဂန္႔ေဂါ
								            	@endif

								            	@if($post->township == 'Kamma')
								            		ကံမ
								            	@endif

								            	@if($post->township == 'Magway')
								            		မေကြး
								            	@endif

								            	@if($post->township == 'Minbu')
								            		မင္းဘူး
								            	@endif

								            	@if($post->township == 'Mindon')
								            		မင္းတုန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Myaing')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myothit')
								            		ၿမိဳ ႔သစ္
								            	@endif

								            	@if($post->township == 'Natmauk')
								            		နတ္ေမာက္
								            	@endif

								            	@if($post->township == 'Ngape')
								            		ငဖဲ
								            	@endif

								            	@if($post->township == 'Pakokku')
								            		ပခုကၠဴ
								            	@endif

								            	@if($post->township == 'Pauk')
								            		ေပါက္
								            	@endif

								            	@if($post->township == 'Pwintbyu')
								            		ပြင့္ျဖဴ
								            	@endif

								            	@if($post->township == 'Salin')
								            		စလင္း
								            	@endif

								            	@if($post->township == 'Saw')
								            		ေဆာ
								            	@endif

								            	@if($post->township == 'Seikphyu')
								            		ဆိပ္ျဖဴ
								            	@endif

								            	@if($post->township == 'Sidoktaya')
								            		ေစတုတၱရာ
								            	@endif

								            	@if($post->township == 'Sinbaungwe')
								            		ဆင္ေပါင္ဝဲ
								            	@endif

								            	@if($post->township == 'Taungdwingyi')
								            		ေတာင္တြင္းႀကီး
								            	@endif

								            	@if($post->township == 'Thayet')
								            		သရပ္
								            	@endif

								            	@if($post->township == 'Tilin')
								            		ထီးလင္း
								            	@endif

								            	@if($post->township == 'Yenangyaung')
								            		ေရနံေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yesagyo')
								            		ေရစႀကိဳ
								            	@endif


								            	<!-- Sagaing's Townships -->
								            	<!-- Sagaing Region (36) -->

								            	@if($post->township == 'Sagaing')
								            		စစ္ကိုင္း
								            	@endif

								            	@if($post->township == 'Monywa')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Shwebo')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Tabayin')
								            		ဒီပဲယင္း
								            	@endif

								            	@if($post->township == 'Katha')
								            		ကသာ
								            	@endif

								            	@if($post->township == 'Ayadaw')
								            		အရာေတာ္
								            	@endif

								            	@if($post->township == 'Banmauk')
								            		ဗန္းေမာက္
								            	@endif

								            	@if($post->township == 'Budalin')
								            		မုတလင္
								            	@endif

								            	@if($post->township == 'ChaungU')
								            		ေခ်ာင္ဦး
								            	@endif

								            	@if($post->township == 'Hkamti')
								            		ခႏၱီး
								            	@endif

								            	@if($post->township == 'Homalin')
								            		ဟုမၼလင္း
								            	@endif

								            	@if($post->township == 'Indaw')
								            		အင္းေတာ္
								            	@endif

								            	@if($post->township == 'Kale')
								            		ကေလး
								            	@endif

								            	@if($post->township == 'Kalewa')
								            		ကေလးဝ
								            	@endif

								            	@if($post->township == 'kanbalu')
								            		ကန္႔ဘလူ
								            	@endif

								            	@if($post->township == 'Kani')
								            		ကနီး
								            	@endif

								            	@if($post->township == 'Kawlin')
								            		ေကာလင္း
								            	@endif

								            	@if($post->township == 'KhinU')
								            		ခင္ဦး
								            	@endif

								            	@if($post->township == 'Kyunhla')
								            		ကၽြန္းလွ
								            	@endif

								            	@if($post->township == 'Lahe')
								            		လဟယ္
								            	@endif

								            	@if($post->township == 'Mawlaik')
								            		ေမာ္လိုက္
								            	@endif

								            	@if($post->township == 'Mingin')
								            		မင္းကင္း
								            	@endif

								            	@if($post->township == 'Myaung')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myinmu')
								            		ျမင္းမူ
								            	@endif

								            	@if($post->township == 'Nanyun')
								            		နန္းယြန္း
								            	@endif

								            	@if($post->township == 'Pale')
								            		ပုလဲ
								            	@endif

								            	@if($post->township == 'Paungbyin')
								            		ေဖာင္းျပင္
								            	@endif

								            	@if($post->township == 'Pinlebu')
								            		ပင္လယ္ဘူး
								            	@endif

								            	@if($post->township == 'Salingyi')
								            		ဆားလင္းႀကီး
								            	@endif

								            	@if($post->township == 'Tamu')
								            		တမူး
								            	@endif

								            	@if($post->township == 'Taze')
								            		တန္႔ဆည္
								            	@endif

								            	@if($post->township == 'Tigyaing')
								            		ထီးခ်ိဳင့္
								            	@endif

								            	@if($post->township == 'Wetlet')
								            		ဝက္လက္
								            	@endif

								            	@if($post->township == 'Wuntho')
								            		ဝန္းသို
								            	@endif

								            	@if($post->township == 'YeU')
								            		ေရဦး
								            	@endif

								            	@if($post->township == 'Yinmabin')
								            		ယင္းမာပင္
								            	@endif


								            	<!-- Tanintharyi's Townships -->
								            	<!-- Tanintharyi Region (9) -->

								            	@if($post->township == 'Dawei')
								            		ထားဝယ္
								            	@endif

								            	@if($post->township == 'Kawthoung')
								            		ေကာ့ေသာင္း
								            	@endif

								            	@if($post->township == 'Myeik')
								            		ၿမိတ္
								            	@endif

								            	@if($post->township == 'Bokpyin')
								            		ဘုတ္ျပင္း
								            	@endif

								            	@if($post->township == 'Kyunsu')
								            		ကၽြန္းစု
								            	@endif

								            	@if($post->township == 'Palaw')
								            		ပူေလာ
								            	@endif

								            	@if($post->township == 'Tanintharyi')
								            		တနသၤာရီ
								            	@endif

								            	@if($post->township == 'Thayetchaung')
								            		သရက္ေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yebyu')
								            		ေရျဖဴ
								            	@endif


								            	<!-- Shan's Townships -->
								            	<!-- Shan State (53) -->

								            	@if($post->township == 'Taunggyi')
								            		ေတာင္ႀကီး
								            	@endif

								            	@if($post->township == 'Kengtung')
								            		က်ိဳင္းတံု
								            	@endif

								            	@if($post->township == 'Tachileik')
								            		တာခ်ီလိတ္
								            	@endif

								            	@if($post->township == 'Hsipaw')
								            		သီေပါ
								            	@endif

								            	@if($post->township == 'Kyuakme')
								            		ေက်ာက္မဲ
								            	@endif

								            	@if($post->township == 'Lashio')
								            		လား႐ႈိး
								            	@endif

								            	@if($post->township == 'Muse')
								            		မူဆယ္
								            	@endif

								            	@if($post->township == 'Nawnghkio')
								            		ေနာင္ခ်ိဳ
								            	@endif

								            	@if($post->township == 'Hopong')
								            		ဟိုပံုး
								            	@endif

								            	@if($post->township == 'Kalaw')
								            		ကေလာ
								            	@endif

								            	@if($post->township == 'Loilen')
								            		လိြဳင္လင္
								            	@endif

								            	@if($post->township == 'Nyaungshwe')
								            		ေညာင္ေရႊ
								            	@endif

								            	@if($post->township == 'Pindaya')
								            		ပင္းတယ
								            	@endif

								            	@if($post->township == 'Pinlaung')
								            		ပင္ေလာင္း
								            	@endif

								            	@if($post->township == 'Matman')
								            		မက္မန္း
								            	@endif

								            	@if($post->township == 'Monghpyak')
								            		မိုင္းျဖတ္
								            	@endif

								            	@if($post->township == 'Monghsat')
								            		မိုင္းဆတ္
								            	@endif

								            	@if($post->township == 'Mongkhet')
								            		မိုင္းခတ္
								            	@endif

								            	@if($post->township == 'Mongla')
								            		မိုင္းလား
								            	@endif

								            	@if($post->township == 'Mongping')
								            		မိုင္းျပင္း
								            	@endif

								            	@if($post->township == 'Mongton')
								            		မိုင္းတုန္း
								            	@endif

								            	@if($post->township == 'Mongyang')
								            		မိုင္းယန္း
								            	@endif
								            	
								            	@if($post->township == 'Mongyawng')
								            		မိုင္းေယာင္း
								            	@endif

								            	@if($post->township == 'Hopang')
								            		ဟိုပန္
								            	@endif

								            	@if($post->township == 'Hseni')
								            		သိႏၷီ
								            	@endif

								            	@if($post->township == 'Konkyan')
								            		ကုန္းၾကမ္း
								            	@endif

								            	@if($post->township == 'Kunlong')
								            		ကြမ္းလံု
								            	@endif

								            	@if($post->township == 'Kutkai')
								            		ကြတ္ခိုင္
								            	@endif

								            	@if($post->township == 'Laukkaing')
								            		ေလာက္ကိုင္
								            	@endif

								            	@if($post->township == 'Mabein')
								            		မဘိန္း
								            	@endif

								            	@if($post->township == 'Mongmao')
								            		မိုင္းေမာ
								            	@endif

								            	@if($post->township == 'Mongmit')
								            		မိုးမိတ္
								            	@endif

								            	@if($post->township == 'Mongyai')
								            		မိုင္းရယ္
								            	@endif

								            	@if($post->township == 'Namhsan')
								            		နမ့္ဆန္
								            	@endif

								            	@if($post->township == 'Namtu')
								            		နမၼတူ
								            	@endif

								            	@if($post->township == 'Nanhkan')
								            		နမ့္ခမ္း
								            	@endif

								            	@if($post->township == 'Pangsang')
								            		ပန္ဆန္း
								            	@endif

								            	@if($post->township == 'Pangwaun')
								            		ပန္ဝိုင္
								            	@endif

								            	@if($post->township == 'Tangyan')
								            		တန္႔ယန္း
								            	@endif

								            	@if($post->township == 'Hsihseng')
								            		ဆီဆိုင္
								            	@endif

								            	@if($post->township == 'Kunhing')
								            		ကြန္ဟိန္း
								            	@endif

								            	@if($post->township == 'Kyethi')
								            		ေက်းသီး
								            	@endif

								            	@if($post->township == 'Laihka')
								            		လဲခ်ား
								            	@endif

								            	@if($post->township == 'Langkho')
								            		လင္းေခး
								            	@endif

								            	@if($post->township == 'Lawksawk')
								            		ရပ္ေစာက္
								            	@endif

								            	@if($post->township == 'Mawkmai')
								            		ေမာက္မယ္
								            	@endif

								            	@if($post->township == 'Monghsu')
								            		မိုင္း႐ႈး
								            	@endif

								            	@if($post->township == 'Mongkaung')
								            		မိုင္းေကာင္း
								            	@endif

								            	@if($post->township == 'Mongnai')
								            		မိုးနဲ
								            	@endif

								            	@if($post->township == 'Mongpan')
								            		မိုင္းပန္
								            	@endif

								            	@if($post->township == 'Nansang')
								            		နမ့္စန္
								            	@endif

								            	@if($post->township == 'Pekon')
								            		ဖယ္ခံု
								            	@endif

								            	@if($post->township == 'Ywangan')
								            		ရြာငံ
								            	@endif


								            	<!-- Kayin's Townships -->
								            	<!-- Kayin State (7) -->

								            	@if($post->township == 'HpaAn')
								            		ဘားအံ
								            	@endif

								            	@if($post->township == 'Kawkareik')
								            		ေကာ့ကရိတ္
								            	@endif

								            	@if($post->township == 'Myawaddy')
								            		ျမဝတီ
								            	@endif

								            	@if($post->township == 'Thandaung')
								            		သံေတာင္
								            	@endif

								            	@if($post->township == 'Hlaingbwe')
								            		လိႈင္းဘြဲ ႔
								            	@endif

								            	@if($post->township == 'Hpapun')
								            		ဖာပြန္
								            	@endif

								            	@if($post->township == 'KyainSeikgyi')
								            		ၾကာအင္းဆိပ္ႀကီး
								            	@endif


								            	<!-- Mon's Townships -->
								            	<!-- Mon State (10) -->

								            	@if($post->township == 'Kyaikto')
								            		က်ိဳက္ထို
								            	@endif

								            	@if($post->township == 'Mawlamyine')
								            		ေမာ္လၿမိဳင္
								            	@endif

								            	@if($post->township == 'Thaton')
								            		သထံု
								            	@endif

								            	@if($post->township == 'Bilin')
								            		ဘီးလင္း
								            	@endif

								            	@if($post->township == 'Chaungzon')
								            		ေခ်ာင္းဆံု
								            	@endif

								            	@if($post->township == 'Kyaikmaraw')
								            		က်ိဳက္မေရာ
								            	@endif

								            	@if($post->township == 'Mudon')
								            		မုဒံု
								            	@endif

								            	@if($post->township == 'Paung')
								            		ေပါင္
								            	@endif

								            	@if($post->township == 'Thanbyuzayat')
								            		သံျဖဴဇရပ္
								            	@endif

								            	@if($post->township == 'Ye')
								            		ေရး
								            	@endif


								            	<!-- Rakhine's Townships -->
								            	<!-- Rakhine State (17) -->

								            	@if($post->township == 'Sittwe')
								            		စစ္ေတြ
								            	@endif

								            	@if($post->township == 'Thandwe')
								            		သံတြဲ
								            	@endif

								            	@if($post->township == 'Toungup')
								            		ေတာင္ကုတ္
								            	@endif

								            	@if($post->township == 'Ann')
								            		အမ္း
								            	@endif

								            	@if($post->township == 'Buthidaung')
								            		ဘူးသီးေတာင္
								            	@endif

								            	@if($post->township == 'Gwa')
								            		ဂြ
								            	@endif

								            	@if($post->township == 'Kyaukpyu')
								            		ေက်ာက္ျဖဴ
								            	@endif

								            	@if($post->township == 'Kyauktaw')
								            		ေက်ာက္ေတာ္
								            	@endif

								            	@if($post->township == 'Maungdaw')
								            		ေမာင္ေတာ
								            	@endif

								            	@if($post->township == 'Minbya')
								            		မင္းျပား
								            	@endif

								            	@if($post->township == 'MraukU')
								            		ေျမာက္ဦး
								            	@endif

								            	@if($post->township == 'Munaung')
								            		မာန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myebon')
								            		ေျမပံု
								            	@endif

								            	@if($post->township == 'Pauktaw')
								            		ေပါက္ေတာ
								            	@endif

								            	@if($post->township == 'Ponnagyun')
								            		ပုဏၰားကၽြန္း
								            	@endif

								            	@if($post->township == 'Ramree')
								            		ရမ္းၿဗဲ
								            	@endif

								            	@if($post->township == 'Rathedaung')
								            		ရေသ့ေတာင္
								            	@endif


								            	<!-- Chin's Townships -->
								            	<!-- Chin State (9) -->

								            	@if($post->township == 'Hakha')
								            		ဟားခါး
								            	@endif

								            	@if($post->township == 'Mindat')
								            		မင္းတပ္
								            	@endif

								            	@if($post->township == 'Falam')
								            		ဖလန္း
								            	@endif

								            	@if($post->township == 'Htantlang')
								            		ထန္တလန္
								            	@endif

								            	@if($post->township == 'Kanpetlet')
								            		ကန္ပက္လက္
								            	@endif

								            	@if($post->township == 'Madupi')
								            		မတူပီ
								            	@endif

								            	@if($post->township == 'Paletwa')
								            		ပလက္ဝ
								            	@endif

								            	@if($post->township == 'Tiddim')
								            		တီးတိန္
								            	@endif

								            	@if($post->township == 'Tonzang')
								            		တြမ္းဇံ
								            	@endif


								            	<!-- Kachin's Townships -->
								            	<!-- Kachin State (17) -->

								            	@if($post->township == 'Myitkyina')
								            		ျမစ္ႀကီးနား
								            	@endif

								            	@if($post->township == 'PutaO')
								            		ပူတာအို
								            	@endif

								            	@if($post->township == 'Bhamo')
								            		ဗန္းေမာ္
								            	@endif

								            	@if($post->township == 'Hpakan')
								            		ဖားကန္႔
								            	@endif

								            	@if($post->township == 'Mogaung')
								            		မိုးေကာင္း
								            	@endif

								            	@if($post->township == 'Mohnyin')
								            		မိုးၫွင္း
								            	@endif

								            	@if($post->township == 'Momauk')
								            		မိုးေမာက္
								            	@endif

								            	@if($post->township == 'Shwegu')
								            		ေရႊကူ
								            	@endif

								            	@if($post->township == 'Injangyang')
								            		အင္ဂ်န္းယန္
								            	@endif

								            	@if($post->township == 'Kawnglanghpu')
								            		ေခါင္လံဖူး
								            	@endif

								            	@if($post->township == 'Machanbaw')
								            		မခ်မ္းေဘာ
								            	@endif

								            	@if($post->township == 'Mansi')
								            		မံစီ
								            	@endif

								            	@if($post->township == 'Nogmung')
								            		ေနာင္မြန္း
								            	@endif

								            	@if($post->township == 'Sumprabum')
								            		ဆြမ္ပရာဘြမ္
								            	@endif

								            	@if($post->township == 'Tanai')
								            		တႏိုင္း
								            	@endif

								            	@if($post->township == 'Tsawlaw')
								            		ေဆာ့ေလာ္
								            	@endif

								            	@if($post->township == 'Waingmaw')
								            		ဝိုင္းေမာ္
								            	@endif


								            	<!-- Kayah's Townships -->
								            	<!-- Kayah State (7) -->

								            	@if($post->township == 'Loikaw')
								            		လိြဳင္ေကာ္
								            	@endif

								            	@if($post->township == 'Bawlakhe')
								            		ေဘာလခဲ
								            	@endif

								            	@if($post->township == 'Demoso')
								            		ဒီေမာဆို
								            	@endif

								            	@if($post->township == 'Hpasawng')
								            		ဖားေဆာင္း
								            	@endif

								            	@if($post->township == 'Hpruso')
								            		ဖ႐ႈးဆိုး
								            	@endif

								            	@if($post->township == 'Mese')
								            		မယ္ဆဲ့
								            	@endif

								            	@if($post->township == 'Shadaw')
								            		ရွားေတာ
								            	@endif


								            	&nbsp;,&nbsp;&nbsp;


								            	@if($post->region == 'Yangon')
								            		ရန္ကုန္တိုင္း
								            	@endif

								            	@if($post->region == 'Mandalay')
								            		မႏၱေလးတိုင္း
								            	@endif

								            	@if($post->region == 'Bago')
								            		ပဲခူးတိုင္း
								            	@endif

								            	@if($post->region == 'Ayeyarwady')
								            		ဧရာဝတီတိုင္း
								            	@endif

								            	@if($post->region == 'Magway')
								            		မေကြးတိုင္း
								            	@endif

								            	@if($post->region == 'Sagaing')
								            		စစ္ကိုင္းတိုင္း
								            	@endif

								            	@if($post->region == 'Tanintharyi')
								            		တနသၤာရီတိုင္း
								            	@endif

								            	@if($post->region == 'Shan')
								            		ရွမ္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayin')
								            		ကရင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Mon')
								            		မြန္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Rakhine')
								            		ရခိုင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Chin')
								            		ခ်င္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kachin')
								            		ကခ်င္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayah')
								            		ကယားျပည္နယ္
								            	@endif
								           	</span>
								           	
			                                <p class="mt-3">
			                                	@if($post->type == 'Apartment')
			                                		တိုက္ခန္း
			                                	@endif

			                                	@if($post->type == 'Condo')
			                                		ကြန္ဒို
			                                	@endif

			                                	@if($post->type == 'House')
			                                		လံုးခ်င္းအိမ္
			                                	@endif

			                                	@if($post->type == 'Land')
			                                		ေျမကြက္ ၊ ျခံကြက္
			                                	@endif

			                                	@if($post->type == 'Office')
			                                		ရုံးခန္း
			                                	@endif

			                                	@if($post->type == 'Shop')
			                                		ဆိုင္ခန္း
			                                	@endif

			                                	@if($post->type == 'Industry')
			                                		စက္မှုဇုန္ ၊ ဂိုေဒါင္
			                                	@endif

			                                	@if($post->type == 'Others')
			                                		အျခား
			                                	@endif
			                                </p>
			                                <p class="mt-2">က်ပ္&nbsp;&nbsp;{{$post->price}}&nbsp;သိန္း</p>
			                                <span>{{$post->bedroom}}&nbsp;<i class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i class="fas fa-bath"></i></span>
			                                <span class="float-right"><i class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
			                                @if($post->specialPost == "Yes")
			                                     <span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">အထူးေျကာ္ျငာ</span>
			                                @endif
							           	</div>
							        </div>
						        </div>
						    </div>
						</div>
					</a>
				@endforeach
	       	@endif
	    </div>

		@foreach($posts as $post)
			<div class="col-md-10">
			    <a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
					<div class="col-md-10" id="myCard">
						<div class="card mt-5">
						    @if(unserialize($post->imgs) == null)
						        <div class="row">
						            <div class="col-md-6">
						             <div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img></div>
						            </div>
						    @endif
						    @if(unserialize($post->imgs) != null)
						     	<div class="row">
						      		<div class="col-md-6">
						       			<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
						      		</div>
						    @endif
							<div class="col-md-6">
							    <div class="card-body">
								    <b><span class="card-title" style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
                                    <br><br>

                                    <span>
								    	<!-- Yangon's Townships -->
								        <!-- Yangon Region (44) -->

								            	@if($post->township == 'Lanmadaw')
								            		လမ္းမေတာ္
								            	@endif

								            	@if($post->township == 'Latha')
								            		လသာ
								            	@endif

								            	@if($post->township == 'Kyauktada')
								            		ေက်ာက္တံတား
								            	@endif

								            	@if($post->township == 'Pabedan')
								            		ပန္းပဲတန္း
								            	@endif

								            	@if($post->township == 'Pazundaung')
								            		ပုဇြန္ေတာင္
								            	@endif

								            	@if($post->township == 'Ahlone')
								            		အလံု
								            	@endif

								            	@if($post->township == 'Kyeemyindaing')
								            		ၾကည့္ျမင္တိုင္
								            	@endif

								            	@if($post->township == 'Sanchaung')
								            		စမ္းေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Bahan')
								            		ဗဟန္း
								            	@endif

								            	@if($post->township == 'Botahtaung')
								            		ဗိုလ္တေထာင္
								            	@endif

								            	@if($post->township == 'Mingalartaungnyunt')
								            		မဂၤလာေတာင္ၫြန္႔
								            	@endif

								            	@if($post->township == 'Tamwe')
								            		တာေမြ
								            	@endif

								            	@if($post->township == 'Yankin')
								            		ရန္ကင္း
								            	@endif

								            	@if($post->township == 'Dagon')
								            		ဒဂံု
								            	@endif

								            	@if($post->township == 'DagonEast')
								            		ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonNorth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSouth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSeik')
								            		ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း
								            	@endif

								            	@if($post->township == 'Kamaryut')
								            		ကမာရြတ္
								            	@endif

								            	@if($post->township == 'Insein')
								            		အင္းစိန္
								            	@endif

								            	@if($post->township == 'Hlaing')
								            		လိႈင္
								            	@endif

								            	@if($post->township == 'Hlaingtharyar')
								            		လိႈင္သာယာ
								            	@endif

								            	@if($post->township == 'Mayangon')
								            		မရမ္းကုန္း
								            	@endif

								            	@if($post->township == 'Mingaladon')
								            		မဂၤလာဒံု
								            	@endif

								            	@if($post->township == 'NorthOkkalapa')
								            		ေျမာက္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'SouthOkkalapa')
								            		ေတာင္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'Thingangyun')
								            		သဃၤန္းကၽြန္း
								            	@endif

								            	@if($post->township == 'Thaketa')
								            		သာေကတ
								            	@endif

								            	@if($post->township == 'Thanlyin')
								            		သံလ်င္
								            	@endif

								            	@if($post->township == 'Dala')
								            		ဒလ
								            	@endif

								            	@if($post->township == 'Dawbon')
								            		ေဒါပံု
								            	@endif

								            	@if($post->township == 'Hmawbi')
								            		ေမွာ္ဘီ
								            	@endif

								            	@if($post->township == 'Hlegu')
								            		လွည္းကူး
								            	@endif

								            	@if($post->township == 'Htantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Kawhmu')
								            		ေကာ့မႉး
								            	@endif

								            	@if($post->township == 'Kayan')
								            		ခရမ္း
								            	@endif

								            	@if($post->township == 'Kungyangon')
								            		ကြမ္းၿခံကုန္း
								            	@endif

								            	@if($post->township == 'Shwepyithar')
								            		ေရႊျပည္သာ
								            	@endif

								            	@if($post->township == 'Taikkyi')
								            		တိုက္ႀကီး
								            	@endif

								            	@if($post->township == 'Thongwa')
								            		သံုးခြ
								            	@endif

								            	@if($post->township == 'Twantay')
								            		တြံ ႔ေတး
								            	@endif

								            	@if($post->township == 'Kyauktan')
								            		ေက်ာက္တန္း
								            	@endif

								            	@if($post->township == 'Seikgyikanaungto')
								            		ဆိပ္ႀကီးခေနာင္တို
								            	@endif

								            	@if($post->township == 'PalaeMyothit')
								            		ပုလဲၿမိဳ ႔သစ္
								            	@endif


								            	<!-- Mandalay's Townships -->
								            	<!-- Mandalay Region (36) -->


								            	@if($post->township == 'AungMyayTharZan')
								            		ေအာင္ေျမသာဇံ
								            	@endif

								            	@if($post->township == 'ChanAyeTharZan')
								            		ခ်မ္းေအးသာဇံ
								            	@endif

								            	@if($post->township == 'MaharAungMyay')
								            		မဟာေအာင္ေျမ
								            	@endif

								            	@if($post->township == 'ChanMyaTharSi')
								            		ခ်မ္းျမသာစည္
								            	@endif

								            	@if($post->township == 'PyiGyiTanKon')
								            		ျပည္ႀကီးတံခြန္
								            	@endif

								            	@if($post->township == 'Amarapura')
								            		အမရပူရ
								            	@endif

								            	@if($post->township == 'PaTheinGyi')
								            		ပုသိမ္ႀကီး
								            	@endif

								            	@if($post->township == 'NayPyiTaw')
								            		ေနျပည္ေတာ္
								            	@endif

								            	@if($post->township == 'Pyinmana')
								            		ပ်ဥ္းမနား
								            	@endif

								            	@if($post->township == 'Tatkon')
								            		တပ္ကုန္း
								            	@endif

								            	@if($post->township == 'Lewe')
								            		လယ္ေဝး
								            	@endif

								            	@if($post->township == 'Dekkhinathiri')
								            		ဒကၡိဏသီရိ
								            	@endif

								            	@if($post->township == 'Ottarathiri')
								            		ဥတၱရသီရိ
								            	@endif

								            	@if($post->township == 'Pobbathiri')
								            		ပုပၺသီရိ
								            	@endif

								            	@if($post->township == 'Zabuthiri')
								            		ဇမၼူသီရိ
								            	@endif

								            	@if($post->township == 'Zeyathiri')
								            		ေဇယ်ာသီရိ
								            	@endif

								            	@if($post->township == 'PyinOoLwin')
								            		ျပင္ဦးလြင္
								            	@endif

								            	@if($post->township == 'Madaya')
								            		မတၱရာ
								            	@endif

								            	@if($post->township == 'Singu')
								            		စဥ့္ကူး
								            	@endif

								            	@if($post->township == 'Thabeikkyin')
								            		သပိတ္က်င္း
								            	@endif

								            	@if($post->township == 'Mogok')
								            		မိုးကုတ္
								            	@endif

								            	@if($post->township == 'Kyaukpadaung')
								            		ေက်ာက္ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Kyaukse')
								            		ေက်ာက္ဆည္
								            	@endif

								            	@if($post->township == 'Sintgaing')
								            		စဥ့္ကိုင္
								            	@endif

								            	@if($post->township == 'Myittha')
								            		ျမစ္သား
								            	@endif

								            	@if($post->township == 'TadaU')
								            		တံတားဦး
								            	@endif

								            	@if($post->township == 'Myingyan')
								            		ျမင္းၿခံ
								            	@endif

								            	@if($post->township == 'Thaungtha')
								            		ေတာင္သာ
								            	@endif

								            	@if($post->township == 'Natogyi')
								            		ႏြားထိုးႀကီး
								            	@endif

								            	@if($post->township == 'Nyaung-U')
								            		ေညာင္ဦး
								            	@endif

								            	@if($post->township == 'Meiktila')
								            		မိတၳီလာ
								            	@endif

								            	@if($post->township == 'Mahlaing')
								            		မလႈိင္
								            	@endif

								            	@if($post->township == 'Thazi')
								            		သာစည္
								            	@endif

								            	@if($post->township == 'Wundwin')
								            		ဝမ္းတြင္း
								            	@endif

								            	@if($post->township == 'Pyawbwe')
								            		ေပ်ာ္ဘြယ္
								            	@endif

								            	@if($post->township == 'Yamethin')
								            		ရမည္းသင္း
								            	@endif


								            	<!-- Bago's Townships -->
								            	<!-- Bago Region (29) -->


								            	@if($post->township == 'Bago')
								            		ပဲခူး
								            	@endif

								            	@if($post->township == 'DaikU')
								            		ဒိုက္ဦး
								            	@endif

								            	@if($post->township == 'Kawa')
								            		ကဝ
								            	@endif

								            	@if($post->township == 'Thanatpin')
								            		သနပ္ပင္
								            	@endif

								            	@if($post->township == 'Waw')
								            		ေဝါ
								            	@endif

								            	@if($post->township == 'Nyaunglebin')
								            		ေညာင္ေလးပင္
								            	@endif

								            	@if($post->township == 'Shwegyin')
								            		ေရႊက်င္
								            	@endif

								            	@if($post->township == 'Pyay')
								            		ျပည္
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Thegon')
								            		သဲကုန္း
								            	@endif

								            	@if($post->township == 'Shwedaung')
								            		ေရႊေတာင္
								            	@endif

								            	@if($post->township == 'Padaung')
								            		ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Paungde')
								            		ေပါင္းတည္
								            	@endif

								            	@if($post->township == 'Nattalin')
								            		နတ္တလင္း
								            	@endif

								            	@if($post->township == 'Zigon')
								            		ဇီးကုန္း
								            	@endif

								            	@if($post->township == 'Tharrawaddy')
								            		သာယာဝတီ
								            	@endif

								            	@if($post->township == 'Gyobingauk')
								            		ႀကိဳ ႔ပင္ေကာက္
								            	@endif

								            	@if($post->township == 'Letpadan')
								            		လက္ပံတန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Monyo')
								            		မိုးညိဳ
								            	@endif

								            	@if($post->township == 'Okpho')
								            		အုတ္ဖို
								            	@endif

								            	@if($post->township == 'Taungoo')
								            		ေတာင္ငူ
								            	@endif

								            	@if($post->township == 'Oktwin')
								            		အုတ္တြင္း
								            	@endif

								            	@if($post->township == 'Tantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Yedashe')
								            		ေရတာရွည္
								            	@endif

								            	@if($post->township == 'Pyu')
								            		ျဖဴ း
								            	@endif

								            	@if($post->township == 'Kyauktaga')
								            		ေက်ာက္တံခါး
								            	@endif

								            	@if($post->township == 'Kyaukkyi')
								            		ေက်ာက္ႀကီး
								            	@endif

								            	@if($post->township == 'HpaYarGyi')
								            		ဘုရားႀကီး
								            	@endif


								            	<!-- Ayeyarwady's Townships -->
								            	<!-- Ayeyarwady Region (25) -->


								            	@if($post->township == 'Bogale')
								            		ဘိုကေလး
								            	@endif

								            	@if($post->township == 'Danubyu')
								            		ဓႏုျဖဴ
								            	@endif

								            	@if($post->township == 'Einme')
								            		အိမ္မဲ
								            	@endif

								            	@if($post->township == 'Hinthada')
								            		ဟသၤာတ
								            	@endif

								            	@if($post->township == 'Ingapu')
								            		အဂၤပူ
								            	@endif

								            	@if($post->township == 'Kangyidaunt')
								            		ကန္ႀကီးေထာင့္
								            	@endif

								            	@if($post->township == 'Kyaiklat')
								            		က်ိဳက္လတ္
								            	@endif

								            	@if($post->township == 'Kyangin')
								            		ႀကံခင္း
								            	@endif

								            	@if($post->township == 'Kyaunggon')
								            		ေက်ာင္းကုန္း
								            	@endif

								            	@if($post->township == 'Kyonpyaw')
								            		က်ံဳေပ်ာ္
								            	@endif

								            	@if($post->township == 'Labutta')
								            		လပြတၱာ
								            	@endif

								            	@if($post->township == 'Lemyethna')
								            		ေလးမ်က္ႏွာ
								            	@endif

								            	@if($post->township == 'Maubin')
								            		မအူပင္
								            	@endif

								            	@if($post->township == 'Mawlamyinegyun')
								            		ေမာ္လၿမိဳင္ကၽြန္း
								            	@endif

								            	@if($post->township == 'Myanaung')
								            		ျမန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myaungmya')
								            		ေျမာင္းျမ
								            	@endif

								            	@if($post->township == 'Ngapudaw')
								            		ငပုေတာ
								            	@endif

								            	@if($post->township == 'Nyaungdon')
								            		ေညာင္တုန္း
								            	@endif

								            	@if($post->township == 'Pantanaw')
								            		ပန္းတေနာ္
								            	@endif

								            	@if($post->township == 'Pathein')
								            		ပုသိမ္
								            	@endif

								            	@if($post->township == 'Pyapon')
								            		ဖ်ာပံု
								            	@endif

								            	@if($post->township == 'Thabaung')
								            		သာေပါင္း
								            	@endif

								            	@if($post->township == 'Wakema')
								            		ဝါးခယ္မ
								            	@endif

								            	@if($post->township == 'Yegyi')
								            		ေရၾကည္
								            	@endif

								            	@if($post->township == 'Zalun')
								            		ဇလြန္
								            	@endif


								            	<!-- Magway's Townships -->
								            	<!-- Magway Region (25) -->


								            	@if($post->township == 'Aunglan')
								            		ေအာင္လံ
								            	@endif

								            	@if($post->township == 'Chauk')
								            		ေခ်ာက္
								            	@endif

								            	@if($post->township == 'Gangaw')
								            		ဂန္႔ေဂါ
								            	@endif

								            	@if($post->township == 'Kamma')
								            		ကံမ
								            	@endif

								            	@if($post->township == 'Magway')
								            		မေကြး
								            	@endif

								            	@if($post->township == 'Minbu')
								            		မင္းဘူး
								            	@endif

								            	@if($post->township == 'Mindon')
								            		မင္းတုန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Myaing')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myothit')
								            		ၿမိဳ ႔သစ္
								            	@endif

								            	@if($post->township == 'Natmauk')
								            		နတ္ေမာက္
								            	@endif

								            	@if($post->township == 'Ngape')
								            		ငဖဲ
								            	@endif

								            	@if($post->township == 'Pakokku')
								            		ပခုကၠဴ
								            	@endif

								            	@if($post->township == 'Pauk')
								            		ေပါက္
								            	@endif

								            	@if($post->township == 'Pwintbyu')
								            		ပြင့္ျဖဴ
								            	@endif

								            	@if($post->township == 'Salin')
								            		စလင္း
								            	@endif

								            	@if($post->township == 'Saw')
								            		ေဆာ
								            	@endif

								            	@if($post->township == 'Seikphyu')
								            		ဆိပ္ျဖဴ
								            	@endif

								            	@if($post->township == 'Sidoktaya')
								            		ေစတုတၱရာ
								            	@endif

								            	@if($post->township == 'Sinbaungwe')
								            		ဆင္ေပါင္ဝဲ
								            	@endif

								            	@if($post->township == 'Taungdwingyi')
								            		ေတာင္တြင္းႀကီး
								            	@endif

								            	@if($post->township == 'Thayet')
								            		သရပ္
								            	@endif

								            	@if($post->township == 'Tilin')
								            		ထီးလင္း
								            	@endif

								            	@if($post->township == 'Yenangyaung')
								            		ေရနံေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yesagyo')
								            		ေရစႀကိဳ
								            	@endif


								            	<!-- Sagaing's Townships -->
								            	<!-- Sagaing Region (36) -->

								            	@if($post->township == 'Sagaing')
								            		စစ္ကိုင္း
								            	@endif

								            	@if($post->township == 'Monywa')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Shwebo')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Tabayin')
								            		ဒီပဲယင္း
								            	@endif

								            	@if($post->township == 'Katha')
								            		ကသာ
								            	@endif

								            	@if($post->township == 'Ayadaw')
								            		အရာေတာ္
								            	@endif

								            	@if($post->township == 'Banmauk')
								            		ဗန္းေမာက္
								            	@endif

								            	@if($post->township == 'Budalin')
								            		မုတလင္
								            	@endif

								            	@if($post->township == 'ChaungU')
								            		ေခ်ာင္ဦး
								            	@endif

								            	@if($post->township == 'Hkamti')
								            		ခႏၱီး
								            	@endif

								            	@if($post->township == 'Homalin')
								            		ဟုမၼလင္း
								            	@endif

								            	@if($post->township == 'Indaw')
								            		အင္းေတာ္
								            	@endif

								            	@if($post->township == 'Kale')
								            		ကေလး
								            	@endif

								            	@if($post->township == 'Kalewa')
								            		ကေလးဝ
								            	@endif

								            	@if($post->township == 'kanbalu')
								            		ကန္႔ဘလူ
								            	@endif

								            	@if($post->township == 'Kani')
								            		ကနီး
								            	@endif

								            	@if($post->township == 'Kawlin')
								            		ေကာလင္း
								            	@endif

								            	@if($post->township == 'KhinU')
								            		ခင္ဦး
								            	@endif

								            	@if($post->township == 'Kyunhla')
								            		ကၽြန္းလွ
								            	@endif

								            	@if($post->township == 'Lahe')
								            		လဟယ္
								            	@endif

								            	@if($post->township == 'Mawlaik')
								            		ေမာ္လိုက္
								            	@endif

								            	@if($post->township == 'Mingin')
								            		မင္းကင္း
								            	@endif

								            	@if($post->township == 'Myaung')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myinmu')
								            		ျမင္းမူ
								            	@endif

								            	@if($post->township == 'Nanyun')
								            		နန္းယြန္း
								            	@endif

								            	@if($post->township == 'Pale')
								            		ပုလဲ
								            	@endif

								            	@if($post->township == 'Paungbyin')
								            		ေဖာင္းျပင္
								            	@endif

								            	@if($post->township == 'Pinlebu')
								            		ပင္လယ္ဘူး
								            	@endif

								            	@if($post->township == 'Salingyi')
								            		ဆားလင္းႀကီး
								            	@endif

								            	@if($post->township == 'Tamu')
								            		တမူး
								            	@endif

								            	@if($post->township == 'Taze')
								            		တန္႔ဆည္
								            	@endif

								            	@if($post->township == 'Tigyaing')
								            		ထီးခ်ိဳင့္
								            	@endif

								            	@if($post->township == 'Wetlet')
								            		ဝက္လက္
								            	@endif

								            	@if($post->township == 'Wuntho')
								            		ဝန္းသို
								            	@endif

								            	@if($post->township == 'YeU')
								            		ေရဦး
								            	@endif

								            	@if($post->township == 'Yinmabin')
								            		ယင္းမာပင္
								            	@endif


								            	<!-- Tanintharyi's Townships -->
								            	<!-- Tanintharyi Region (9) -->

								            	@if($post->township == 'Dawei')
								            		ထားဝယ္
								            	@endif

								            	@if($post->township == 'Kawthoung')
								            		ေကာ့ေသာင္း
								            	@endif

								            	@if($post->township == 'Myeik')
								            		ၿမိတ္
								            	@endif

								            	@if($post->township == 'Bokpyin')
								            		ဘုတ္ျပင္း
								            	@endif

								            	@if($post->township == 'Kyunsu')
								            		ကၽြန္းစု
								            	@endif

								            	@if($post->township == 'Palaw')
								            		ပူေလာ
								            	@endif

								            	@if($post->township == 'Tanintharyi')
								            		တနသၤာရီ
								            	@endif

								            	@if($post->township == 'Thayetchaung')
								            		သရက္ေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yebyu')
								            		ေရျဖဴ
								            	@endif


								            	<!-- Shan's Townships -->
								            	<!-- Shan State (53) -->

								            	@if($post->township == 'Taunggyi')
								            		ေတာင္ႀကီး
								            	@endif

								            	@if($post->township == 'Kengtung')
								            		က်ိဳင္းတံု
								            	@endif

								            	@if($post->township == 'Tachileik')
								            		တာခ်ီလိတ္
								            	@endif

								            	@if($post->township == 'Hsipaw')
								            		သီေပါ
								            	@endif

								            	@if($post->township == 'Kyuakme')
								            		ေက်ာက္မဲ
								            	@endif

								            	@if($post->township == 'Lashio')
								            		လား႐ႈိး
								            	@endif

								            	@if($post->township == 'Muse')
								            		မူဆယ္
								            	@endif

								            	@if($post->township == 'Nawnghkio')
								            		ေနာင္ခ်ိဳ
								            	@endif

								            	@if($post->township == 'Hopong')
								            		ဟိုပံုး
								            	@endif

								            	@if($post->township == 'Kalaw')
								            		ကေလာ
								            	@endif

								            	@if($post->township == 'Loilen')
								            		လိြဳင္လင္
								            	@endif

								            	@if($post->township == 'Nyaungshwe')
								            		ေညာင္ေရႊ
								            	@endif

								            	@if($post->township == 'Pindaya')
								            		ပင္းတယ
								            	@endif

								            	@if($post->township == 'Pinlaung')
								            		ပင္ေလာင္း
								            	@endif

								            	@if($post->township == 'Matman')
								            		မက္မန္း
								            	@endif

								            	@if($post->township == 'Monghpyak')
								            		မိုင္းျဖတ္
								            	@endif

								            	@if($post->township == 'Monghsat')
								            		မိုင္းဆတ္
								            	@endif

								            	@if($post->township == 'Mongkhet')
								            		မိုင္းခတ္
								            	@endif

								            	@if($post->township == 'Mongla')
								            		မိုင္းလား
								            	@endif

								            	@if($post->township == 'Mongping')
								            		မိုင္းျပင္း
								            	@endif

								            	@if($post->township == 'Mongton')
								            		မိုင္းတုန္း
								            	@endif

								            	@if($post->township == 'Mongyang')
								            		မိုင္းယန္း
								            	@endif
								            	
								            	@if($post->township == 'Mongyawng')
								            		မိုင္းေယာင္း
								            	@endif

								            	@if($post->township == 'Hopang')
								            		ဟိုပန္
								            	@endif

								            	@if($post->township == 'Hseni')
								            		သိႏၷီ
								            	@endif

								            	@if($post->township == 'Konkyan')
								            		ကုန္းၾကမ္း
								            	@endif

								            	@if($post->township == 'Kunlong')
								            		ကြမ္းလံု
								            	@endif

								            	@if($post->township == 'Kutkai')
								            		ကြတ္ခိုင္
								            	@endif

								            	@if($post->township == 'Laukkaing')
								            		ေလာက္ကိုင္
								            	@endif

								            	@if($post->township == 'Mabein')
								            		မဘိန္း
								            	@endif

								            	@if($post->township == 'Mongmao')
								            		မိုင္းေမာ
								            	@endif

								            	@if($post->township == 'Mongmit')
								            		မိုးမိတ္
								            	@endif

								            	@if($post->township == 'Mongyai')
								            		မိုင္းရယ္
								            	@endif

								            	@if($post->township == 'Namhsan')
								            		နမ့္ဆန္
								            	@endif

								            	@if($post->township == 'Namtu')
								            		နမၼတူ
								            	@endif

								            	@if($post->township == 'Nanhkan')
								            		နမ့္ခမ္း
								            	@endif

								            	@if($post->township == 'Pangsang')
								            		ပန္ဆန္း
								            	@endif

								            	@if($post->township == 'Pangwaun')
								            		ပန္ဝိုင္
								            	@endif

								            	@if($post->township == 'Tangyan')
								            		တန္႔ယန္း
								            	@endif

								            	@if($post->township == 'Hsihseng')
								            		ဆီဆိုင္
								            	@endif

								            	@if($post->township == 'Kunhing')
								            		ကြန္ဟိန္း
								            	@endif

								            	@if($post->township == 'Kyethi')
								            		ေက်းသီး
								            	@endif

								            	@if($post->township == 'Laihka')
								            		လဲခ်ား
								            	@endif

								            	@if($post->township == 'Langkho')
								            		လင္းေခး
								            	@endif

								            	@if($post->township == 'Lawksawk')
								            		ရပ္ေစာက္
								            	@endif

								            	@if($post->township == 'Mawkmai')
								            		ေမာက္မယ္
								            	@endif

								            	@if($post->township == 'Monghsu')
								            		မိုင္း႐ႈး
								            	@endif

								            	@if($post->township == 'Mongkaung')
								            		မိုင္းေကာင္း
								            	@endif

								            	@if($post->township == 'Mongnai')
								            		မိုးနဲ
								            	@endif

								            	@if($post->township == 'Mongpan')
								            		မိုင္းပန္
								            	@endif

								            	@if($post->township == 'Nansang')
								            		နမ့္စန္
								            	@endif

								            	@if($post->township == 'Pekon')
								            		ဖယ္ခံု
								            	@endif

								            	@if($post->township == 'Ywangan')
								            		ရြာငံ
								            	@endif


								            	<!-- Kayin's Townships -->
								            	<!-- Kayin State (7) -->

								            	@if($post->township == 'HpaAn')
								            		ဘားအံ
								            	@endif

								            	@if($post->township == 'Kawkareik')
								            		ေကာ့ကရိတ္
								            	@endif

								            	@if($post->township == 'Myawaddy')
								            		ျမဝတီ
								            	@endif

								            	@if($post->township == 'Thandaung')
								            		သံေတာင္
								            	@endif

								            	@if($post->township == 'Hlaingbwe')
								            		လိႈင္းဘြဲ ႔
								            	@endif

								            	@if($post->township == 'Hpapun')
								            		ဖာပြန္
								            	@endif

								            	@if($post->township == 'KyainSeikgyi')
								            		ၾကာအင္းဆိပ္ႀကီး
								            	@endif


								            	<!-- Mon's Townships -->
								            	<!-- Mon State (10) -->

								            	@if($post->township == 'Kyaikto')
								            		က်ိဳက္ထို
								            	@endif

								            	@if($post->township == 'Mawlamyine')
								            		ေမာ္လၿမိဳင္
								            	@endif

								            	@if($post->township == 'Thaton')
								            		သထံု
								            	@endif

								            	@if($post->township == 'Bilin')
								            		ဘီးလင္း
								            	@endif

								            	@if($post->township == 'Chaungzon')
								            		ေခ်ာင္းဆံု
								            	@endif

								            	@if($post->township == 'Kyaikmaraw')
								            		က်ိဳက္မေရာ
								            	@endif

								            	@if($post->township == 'Mudon')
								            		မုဒံု
								            	@endif

								            	@if($post->township == 'Paung')
								            		ေပါင္
								            	@endif

								            	@if($post->township == 'Thanbyuzayat')
								            		သံျဖဴဇရပ္
								            	@endif

								            	@if($post->township == 'Ye')
								            		ေရး
								            	@endif


								            	<!-- Rakhine's Townships -->
								            	<!-- Rakhine State (17) -->

								            	@if($post->township == 'Sittwe')
								            		စစ္ေတြ
								            	@endif

								            	@if($post->township == 'Thandwe')
								            		သံတြဲ
								            	@endif

								            	@if($post->township == 'Toungup')
								            		ေတာင္ကုတ္
								            	@endif

								            	@if($post->township == 'Ann')
								            		အမ္း
								            	@endif

								            	@if($post->township == 'Buthidaung')
								            		ဘူးသီးေတာင္
								            	@endif

								            	@if($post->township == 'Gwa')
								            		ဂြ
								            	@endif

								            	@if($post->township == 'Kyaukpyu')
								            		ေက်ာက္ျဖဴ
								            	@endif

								            	@if($post->township == 'Kyauktaw')
								            		ေက်ာက္ေတာ္
								            	@endif

								            	@if($post->township == 'Maungdaw')
								            		ေမာင္ေတာ
								            	@endif

								            	@if($post->township == 'Minbya')
								            		မင္းျပား
								            	@endif

								            	@if($post->township == 'MraukU')
								            		ေျမာက္ဦး
								            	@endif

								            	@if($post->township == 'Munaung')
								            		မာန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myebon')
								            		ေျမပံု
								            	@endif

								            	@if($post->township == 'Pauktaw')
								            		ေပါက္ေတာ
								            	@endif

								            	@if($post->township == 'Ponnagyun')
								            		ပုဏၰားကၽြန္း
								            	@endif

								            	@if($post->township == 'Ramree')
								            		ရမ္းၿဗဲ
								            	@endif

								            	@if($post->township == 'Rathedaung')
								            		ရေသ့ေတာင္
								            	@endif


								            	<!-- Chin's Townships -->
								            	<!-- Chin State (9) -->

								            	@if($post->township == 'Hakha')
								            		ဟားခါး
								            	@endif

								            	@if($post->township == 'Mindat')
								            		မင္းတပ္
								            	@endif

								            	@if($post->township == 'Falam')
								            		ဖလန္း
								            	@endif

								            	@if($post->township == 'Htantlang')
								            		ထန္တလန္
								            	@endif

								            	@if($post->township == 'Kanpetlet')
								            		ကန္ပက္လက္
								            	@endif

								            	@if($post->township == 'Madupi')
								            		မတူပီ
								            	@endif

								            	@if($post->township == 'Paletwa')
								            		ပလက္ဝ
								            	@endif

								            	@if($post->township == 'Tiddim')
								            		တီးတိန္
								            	@endif

								            	@if($post->township == 'Tonzang')
								            		တြမ္းဇံ
								            	@endif


								            	<!-- Kachin's Townships -->
								            	<!-- Kachin State (17) -->

								            	@if($post->township == 'Myitkyina')
								            		ျမစ္ႀကီးနား
								            	@endif

								            	@if($post->township == 'PutaO')
								            		ပူတာအို
								            	@endif

								            	@if($post->township == 'Bhamo')
								            		ဗန္းေမာ္
								            	@endif

								            	@if($post->township == 'Hpakan')
								            		ဖားကန္႔
								            	@endif

								            	@if($post->township == 'Mogaung')
								            		မိုးေကာင္း
								            	@endif

								            	@if($post->township == 'Mohnyin')
								            		မိုးၫွင္း
								            	@endif

								            	@if($post->township == 'Momauk')
								            		မိုးေမာက္
								            	@endif

								            	@if($post->township == 'Shwegu')
								            		ေရႊကူ
								            	@endif

								            	@if($post->township == 'Injangyang')
								            		အင္ဂ်န္းယန္
								            	@endif

								            	@if($post->township == 'Kawnglanghpu')
								            		ေခါင္လံဖူး
								            	@endif

								            	@if($post->township == 'Machanbaw')
								            		မခ်မ္းေဘာ
								            	@endif

								            	@if($post->township == 'Mansi')
								            		မံစီ
								            	@endif

								            	@if($post->township == 'Nogmung')
								            		ေနာင္မြန္း
								            	@endif

								            	@if($post->township == 'Sumprabum')
								            		ဆြမ္ပရာဘြမ္
								            	@endif

								            	@if($post->township == 'Tanai')
								            		တႏိုင္း
								            	@endif

								            	@if($post->township == 'Tsawlaw')
								            		ေဆာ့ေလာ္
								            	@endif

								            	@if($post->township == 'Waingmaw')
								            		ဝိုင္းေမာ္
								            	@endif


								            	<!-- Kayah's Townships -->
								            	<!-- Kayah State (7) -->

								            	@if($post->township == 'Loikaw')
								            		လိြဳင္ေကာ္
								            	@endif

								            	@if($post->township == 'Bawlakhe')
								            		ေဘာလခဲ
								            	@endif

								            	@if($post->township == 'Demoso')
								            		ဒီေမာဆို
								            	@endif

								            	@if($post->township == 'Hpasawng')
								            		ဖားေဆာင္း
								            	@endif

								            	@if($post->township == 'Hpruso')
								            		ဖ႐ႈးဆိုး
								            	@endif

								            	@if($post->township == 'Mese')
								            		မယ္ဆဲ့
								            	@endif

								            	@if($post->township == 'Shadaw')
								            		ရွားေတာ
								            	@endif

								    	&nbsp;,&nbsp;&nbsp;
								    	
								    			@if($post->region == 'Yangon')
								            		ရန္ကုန္တိုင္း
								            	@endif

								            	@if($post->region == 'Mandalay')
								            		မႏၱေလးတိုင္း
								            	@endif

								            	@if($post->region == 'Bago')
								            		ပဲခူးတိုင္း
								            	@endif

								            	@if($post->region == 'Ayeyarwady')
								            		ဧရာဝတီတိုင္း
								            	@endif

								            	@if($post->region == 'Magway')
								            		မေကြးတိုင္း
								            	@endif

								            	@if($post->region == 'Sagaing')
								            		စစ္ကိုင္းတိုင္း
								            	@endif

								            	@if($post->region == 'Tanintharyi')
								            		တနသၤာရီတိုင္း
								            	@endif

								            	@if($post->region == 'Shan')
								            		ရွမ္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayin')
								            		ကရင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Mon')
								            		မြန္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Rakhine')
								            		ရခိုင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Chin')
								            		ခ်င္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kachin')
								            		ကခ်င္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayah')
								            		ကယားျပည္နယ္
								            	@endif
								    </span>
			                        <p class="mt-3">
			                        	@if($post->type == 'Apartment')
			                                		တိုက္ခန္း
			                                	@endif

			                                	@if($post->type == 'Condo')
			                                		ကြန္ဒို
			                                	@endif

			                                	@if($post->type == 'House')
			                                		လံုးခ်င္းအိမ္
			                                	@endif

			                                	@if($post->type == 'Land')
			                                		ေျမကြက္ ၊ ျခံကြက္
			                                	@endif

			                                	@if($post->type == 'Office')
			                                		ရုံးခန္း
			                                	@endif

			                                	@if($post->type == 'Shop')
			                                		ဆိုင္ခန္း
			                                	@endif

			                                	@if($post->type == 'Industry')
			                                		စက္မှုဇုန္ ၊ ဂိုေဒါင္
			                                	@endif

			                                	@if($post->type == 'Others')
			                                		အျခား
			                                	@endif
			                        </p>
			                        <p class="mt-2">က်ပ္&nbsp;&nbsp;{{$post->price}}&nbsp;သိန္း</p>
			                        <span>{{$post->bedroom}}&nbsp;<i class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i class="fas fa-bath"></i></span>
			                        <span class="float-right"><i class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
			                        @if($post->specialPost == "Yes")
			                            <span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">အထူးေျကာ္ျငာ</span>
			                        @endif
							    </div>
							</div>
						</div>
					</div>
				</div>
			</a>
		</div>
		@endforeach
	@endif
</div>

    <div class="container-fluid mt-5">
    	@if(session('pp'))
    		<h2 class="text-secondary">{{session('pp')}}</h2>
    		<hr class="bg-dark">
    	@endif
        <div class="row" align="left">
        	@if(session('normal'))
        		@if(session('specialPost'))
		            @foreach($specialPost as $post)
		                <div class="col-md-10">
							<a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
								<div class="col-md-10" id="myCard">
							        <div class="card mt-5">
							           @if(unserialize($post->imgs) == null)
							                <div class="row">
							                	<div class="col-md-6">
							                		<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img></div>
							                	</div>
							            @endif
							            @if(unserialize($post->imgs) != null)
							            	<div class="row">
							            		<div class="col-md-6">
							            			<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
							            		</div>
							            @endif
								           	<div class="col-md-6">
								           		<div class="card-body">
    								            <b><span class="card-title" style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
                                                <br><br>
                                                
									           <span>

									            <!-- Yangon's Townships -->
								            	<!-- Yangon Region (44) -->


								            	@if($post->township == 'Lanmadaw')
								            		လမ္းမေတာ္
								            	@endif

								            	@if($post->township == 'Latha')
								            		လသာ
								            	@endif

								            	@if($post->township == 'Kyauktada')
								            		ေက်ာက္တံတား
								            	@endif

								            	@if($post->township == 'Pabedan')
								            		ပန္းပဲတန္း
								            	@endif

								            	@if($post->township == 'Pazundaung')
								            		ပုဇြန္ေတာင္
								            	@endif

								            	@if($post->township == 'Ahlone')
								            		အလံု
								            	@endif

								            	@if($post->township == 'Kyeemyindaing')
								            		ၾကည့္ျမင္တိုင္
								            	@endif

								            	@if($post->township == 'Sanchaung')
								            		စမ္းေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Bahan')
								            		ဗဟန္း
								            	@endif

								            	@if($post->township == 'Botahtaung')
								            		ဗိုလ္တေထာင္
								            	@endif

								            	@if($post->township == 'Mingalartaungnyunt')
								            		မဂၤလာေတာင္ၫြန္႔
								            	@endif

								            	@if($post->township == 'Tamwe')
								            		တာေမြ
								            	@endif

								            	@if($post->township == 'Yankin')
								            		ရန္ကင္း
								            	@endif

								            	@if($post->township == 'Dagon')
								            		ဒဂံု
								            	@endif

								            	@if($post->township == 'DagonEast')
								            		ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonNorth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSouth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSeik')
								            		ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း
								            	@endif

								            	@if($post->township == 'Kamaryut')
								            		ကမာရြတ္
								            	@endif

								            	@if($post->township == 'Insein')
								            		အင္းစိန္
								            	@endif

								            	@if($post->township == 'Hlaing')
								            		လိႈင္
								            	@endif

								            	@if($post->township == 'Hlaingtharyar')
								            		လိႈင္သာယာ
								            	@endif

								            	@if($post->township == 'Mayangon')
								            		မရမ္းကုန္း
								            	@endif

								            	@if($post->township == 'Mingaladon')
								            		မဂၤလာဒံု
								            	@endif

								            	@if($post->township == 'NorthOkkalapa')
								            		ေျမာက္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'SouthOkkalapa')
								            		ေတာင္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'Thingangyun')
								            		သဃၤန္းကၽြန္း
								            	@endif

								            	@if($post->township == 'Thaketa')
								            		သာေကတ
								            	@endif

								            	@if($post->township == 'Thanlyin')
								            		သံလ်င္
								            	@endif

								            	@if($post->township == 'Dala')
								            		ဒလ
								            	@endif

								            	@if($post->township == 'Dawbon')
								            		ေဒါပံု
								            	@endif

								            	@if($post->township == 'Hmawbi')
								            		ေမွာ္ဘီ
								            	@endif

								            	@if($post->township == 'Hlegu')
								            		လွည္းကူး
								            	@endif

								            	@if($post->township == 'Htantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Kawhmu')
								            		ေကာ့မႉး
								            	@endif

								            	@if($post->township == 'Kayan')
								            		ခရမ္း
								            	@endif

								            	@if($post->township == 'Kungyangon')
								            		ကြမ္းၿခံကုန္း
								            	@endif

								            	@if($post->township == 'Shwepyithar')
								            		ေရႊျပည္သာ
								            	@endif

								            	@if($post->township == 'Taikkyi')
								            		တိုက္ႀကီး
								            	@endif

								            	@if($post->township == 'Thongwa')
								            		သံုးခြ
								            	@endif

								            	@if($post->township == 'Twantay')
								            		တြံ ႔ေတး
								            	@endif

								            	@if($post->township == 'Kyauktan')
								            		ေက်ာက္တန္း
								            	@endif

								            	@if($post->township == 'Seikgyikanaungto')
								            		ဆိပ္ႀကီးခေနာင္တို
								            	@endif

								            	@if($post->township == 'PalaeMyothit')
								            		ပုလဲၿမိဳ ႔သစ္
								            	@endif


								            	<!-- Mandalay's Townships -->
								            	<!-- Mandalay Region (36) -->


								            	@if($post->township == 'AungMyayTharZan')
								            		ေအာင္ေျမသာဇံ
								            	@endif

								            	@if($post->township == 'ChanAyeTharZan')
								            		ခ်မ္းေအးသာဇံ
								            	@endif

								            	@if($post->township == 'MaharAungMyay')
								            		မဟာေအာင္ေျမ
								            	@endif

								            	@if($post->township == 'ChanMyaTharSi')
								            		ခ်မ္းျမသာစည္
								            	@endif

								            	@if($post->township == 'PyiGyiTanKon')
								            		ျပည္ႀကီးတံခြန္
								            	@endif

								            	@if($post->township == 'Amarapura')
								            		အမရပူရ
								            	@endif

								            	@if($post->township == 'PaTheinGyi')
								            		ပုသိမ္ႀကီး
								            	@endif

								            	@if($post->township == 'NayPyiTaw')
								            		ေနျပည္ေတာ္
								            	@endif

								            	@if($post->township == 'Pyinmana')
								            		ပ်ဥ္းမနား
								            	@endif

								            	@if($post->township == 'Tatkon')
								            		တပ္ကုန္း
								            	@endif

								            	@if($post->township == 'Lewe')
								            		လယ္ေဝး
								            	@endif

								            	@if($post->township == 'Dekkhinathiri')
								            		ဒကၡိဏသီရိ
								            	@endif

								            	@if($post->township == 'Ottarathiri')
								            		ဥတၱရသီရိ
								            	@endif

								            	@if($post->township == 'Pobbathiri')
								            		ပုပၺသီရိ
								            	@endif

								            	@if($post->township == 'Zabuthiri')
								            		ဇမၼူသီရိ
								            	@endif

								            	@if($post->township == 'Zeyathiri')
								            		ေဇယ်ာသီရိ
								            	@endif

								            	@if($post->township == 'PyinOoLwin')
								            		ျပင္ဦးလြင္
								            	@endif

								            	@if($post->township == 'Madaya')
								            		မတၱရာ
								            	@endif

								            	@if($post->township == 'Singu')
								            		စဥ့္ကူး
								            	@endif

								            	@if($post->township == 'Thabeikkyin')
								            		သပိတ္က်င္း
								            	@endif

								            	@if($post->township == 'Mogok')
								            		မိုးကုတ္
								            	@endif

								            	@if($post->township == 'Kyaukpadaung')
								            		ေက်ာက္ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Kyaukse')
								            		ေက်ာက္ဆည္
								            	@endif

								            	@if($post->township == 'Sintgaing')
								            		စဥ့္ကိုင္
								            	@endif

								            	@if($post->township == 'Myittha')
								            		ျမစ္သား
								            	@endif

								            	@if($post->township == 'TadaU')
								            		တံတားဦး
								            	@endif

								            	@if($post->township == 'Myingyan')
								            		ျမင္းၿခံ
								            	@endif

								            	@if($post->township == 'Thaungtha')
								            		ေတာင္သာ
								            	@endif

								            	@if($post->township == 'Natogyi')
								            		ႏြားထိုးႀကီး
								            	@endif

								            	@if($post->township == 'Nyaung-U')
								            		ေညာင္ဦး
								            	@endif

								            	@if($post->township == 'Meiktila')
								            		မိတၳီလာ
								            	@endif

								            	@if($post->township == 'Mahlaing')
								            		မလႈိင္
								            	@endif

								            	@if($post->township == 'Thazi')
								            		သာစည္
								            	@endif

								            	@if($post->township == 'Wundwin')
								            		ဝမ္းတြင္း
								            	@endif

								            	@if($post->township == 'Pyawbwe')
								            		ေပ်ာ္ဘြယ္
								            	@endif

								            	@if($post->township == 'Yamethin')
								            		ရမည္းသင္း
								            	@endif


								            	<!-- Bago's Townships -->
								            	<!-- Bago Region (29) -->


								            	@if($post->township == 'Bago')
								            		ပဲခူး
								            	@endif

								            	@if($post->township == 'DaikU')
								            		ဒိုက္ဦး
								            	@endif

								            	@if($post->township == 'Kawa')
								            		ကဝ
								            	@endif

								            	@if($post->township == 'Thanatpin')
								            		သနပ္ပင္
								            	@endif

								            	@if($post->township == 'Waw')
								            		ေဝါ
								            	@endif

								            	@if($post->township == 'Nyaunglebin')
								            		ေညာင္ေလးပင္
								            	@endif

								            	@if($post->township == 'Shwegyin')
								            		ေရႊက်င္
								            	@endif

								            	@if($post->township == 'Pyay')
								            		ျပည္
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Thegon')
								            		သဲကုန္း
								            	@endif

								            	@if($post->township == 'Shwedaung')
								            		ေရႊေတာင္
								            	@endif

								            	@if($post->township == 'Padaung')
								            		ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Paungde')
								            		ေပါင္းတည္
								            	@endif

								            	@if($post->township == 'Nattalin')
								            		နတ္တလင္း
								            	@endif

								            	@if($post->township == 'Zigon')
								            		ဇီးကုန္း
								            	@endif

								            	@if($post->township == 'Tharrawaddy')
								            		သာယာဝတီ
								            	@endif

								            	@if($post->township == 'Gyobingauk')
								            		ႀကိဳ ႔ပင္ေကာက္
								            	@endif

								            	@if($post->township == 'Letpadan')
								            		လက္ပံတန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Monyo')
								            		မိုးညိဳ
								            	@endif

								            	@if($post->township == 'Okpho')
								            		အုတ္ဖို
								            	@endif

								            	@if($post->township == 'Taungoo')
								            		ေတာင္ငူ
								            	@endif

								            	@if($post->township == 'Oktwin')
								            		အုတ္တြင္း
								            	@endif

								            	@if($post->township == 'Tantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Yedashe')
								            		ေရတာရွည္
								            	@endif

								            	@if($post->township == 'Pyu')
								            		ျဖဴ း
								            	@endif

								            	@if($post->township == 'Kyauktaga')
								            		ေက်ာက္တံခါး
								            	@endif

								            	@if($post->township == 'Kyaukkyi')
								            		ေက်ာက္ႀကီး
								            	@endif

								            	@if($post->township == 'HpaYarGyi')
								            		ဘုရားႀကီး
								            	@endif


								            	<!-- Ayeyarwady's Townships -->
								            	<!-- Ayeyarwady Region (25) -->


								            	@if($post->township == 'Bogale')
								            		ဘိုကေလး
								            	@endif

								            	@if($post->township == 'Danubyu')
								            		ဓႏုျဖဴ
								            	@endif

								            	@if($post->township == 'Einme')
								            		အိမ္မဲ
								            	@endif

								            	@if($post->township == 'Hinthada')
								            		ဟသၤာတ
								            	@endif

								            	@if($post->township == 'Ingapu')
								            		အဂၤပူ
								            	@endif

								            	@if($post->township == 'Kangyidaunt')
								            		ကန္ႀကီးေထာင့္
								            	@endif

								            	@if($post->township == 'Kyaiklat')
								            		က်ိဳက္လတ္
								            	@endif

								            	@if($post->township == 'Kyangin')
								            		ႀကံခင္း
								            	@endif

								            	@if($post->township == 'Kyaunggon')
								            		ေက်ာင္းကုန္း
								            	@endif

								            	@if($post->township == 'Kyonpyaw')
								            		က်ံဳေပ်ာ္
								            	@endif

								            	@if($post->township == 'Labutta')
								            		လပြတၱာ
								            	@endif

								            	@if($post->township == 'Lemyethna')
								            		ေလးမ်က္ႏွာ
								            	@endif

								            	@if($post->township == 'Maubin')
								            		မအူပင္
								            	@endif

								            	@if($post->township == 'Mawlamyinegyun')
								            		ေမာ္လၿမိဳင္ကၽြန္း
								            	@endif

								            	@if($post->township == 'Myanaung')
								            		ျမန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myaungmya')
								            		ေျမာင္းျမ
								            	@endif

								            	@if($post->township == 'Ngapudaw')
								            		ငပုေတာ
								            	@endif

								            	@if($post->township == 'Nyaungdon')
								            		ေညာင္တုန္း
								            	@endif

								            	@if($post->township == 'Pantanaw')
								            		ပန္းတေနာ္
								            	@endif

								            	@if($post->township == 'Pathein')
								            		ပုသိမ္
								            	@endif

								            	@if($post->township == 'Pyapon')
								            		ဖ်ာပံု
								            	@endif

								            	@if($post->township == 'Thabaung')
								            		သာေပါင္း
								            	@endif

								            	@if($post->township == 'Wakema')
								            		ဝါးခယ္မ
								            	@endif

								            	@if($post->township == 'Yegyi')
								            		ေရၾကည္
								            	@endif

								            	@if($post->township == 'Zalun')
								            		ဇလြန္
								            	@endif


								            	<!-- Magway's Townships -->
								            	<!-- Magway Region (25) -->


								            	@if($post->township == 'Aunglan')
								            		ေအာင္လံ
								            	@endif

								            	@if($post->township == 'Chauk')
								            		ေခ်ာက္
								            	@endif

								            	@if($post->township == 'Gangaw')
								            		ဂန္႔ေဂါ
								            	@endif

								            	@if($post->township == 'Kamma')
								            		ကံမ
								            	@endif

								            	@if($post->township == 'Magway')
								            		မေကြး
								            	@endif

								            	@if($post->township == 'Minbu')
								            		မင္းဘူး
								            	@endif

								            	@if($post->township == 'Mindon')
								            		မင္းတုန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Myaing')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myothit')
								            		ၿမိဳ ႔သစ္
								            	@endif

								            	@if($post->township == 'Natmauk')
								            		နတ္ေမာက္
								            	@endif

								            	@if($post->township == 'Ngape')
								            		ငဖဲ
								            	@endif

								            	@if($post->township == 'Pakokku')
								            		ပခုကၠဴ
								            	@endif

								            	@if($post->township == 'Pauk')
								            		ေပါက္
								            	@endif

								            	@if($post->township == 'Pwintbyu')
								            		ပြင့္ျဖဴ
								            	@endif

								            	@if($post->township == 'Salin')
								            		စလင္း
								            	@endif

								            	@if($post->township == 'Saw')
								            		ေဆာ
								            	@endif

								            	@if($post->township == 'Seikphyu')
								            		ဆိပ္ျဖဴ
								            	@endif

								            	@if($post->township == 'Sidoktaya')
								            		ေစတုတၱရာ
								            	@endif

								            	@if($post->township == 'Sinbaungwe')
								            		ဆင္ေပါင္ဝဲ
								            	@endif

								            	@if($post->township == 'Taungdwingyi')
								            		ေတာင္တြင္းႀကီး
								            	@endif

								            	@if($post->township == 'Thayet')
								            		သရပ္
								            	@endif

								            	@if($post->township == 'Tilin')
								            		ထီးလင္း
								            	@endif

								            	@if($post->township == 'Yenangyaung')
								            		ေရနံေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yesagyo')
								            		ေရစႀကိဳ
								            	@endif


								            	<!-- Sagaing's Townships -->
								            	<!-- Sagaing Region (36) -->

								            	@if($post->township == 'Sagaing')
								            		စစ္ကိုင္း
								            	@endif

								            	@if($post->township == 'Monywa')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Shwebo')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Tabayin')
								            		ဒီပဲယင္း
								            	@endif

								            	@if($post->township == 'Katha')
								            		ကသာ
								            	@endif

								            	@if($post->township == 'Ayadaw')
								            		အရာေတာ္
								            	@endif

								            	@if($post->township == 'Banmauk')
								            		ဗန္းေမာက္
								            	@endif

								            	@if($post->township == 'Budalin')
								            		မုတလင္
								            	@endif

								            	@if($post->township == 'ChaungU')
								            		ေခ်ာင္ဦး
								            	@endif

								            	@if($post->township == 'Hkamti')
								            		ခႏၱီး
								            	@endif

								            	@if($post->township == 'Homalin')
								            		ဟုမၼလင္း
								            	@endif

								            	@if($post->township == 'Indaw')
								            		အင္းေတာ္
								            	@endif

								            	@if($post->township == 'Kale')
								            		ကေလး
								            	@endif

								            	@if($post->township == 'Kalewa')
								            		ကေလးဝ
								            	@endif

								            	@if($post->township == 'kanbalu')
								            		ကန္႔ဘလူ
								            	@endif

								            	@if($post->township == 'Kani')
								            		ကနီး
								            	@endif

								            	@if($post->township == 'Kawlin')
								            		ေကာလင္း
								            	@endif

								            	@if($post->township == 'KhinU')
								            		ခင္ဦး
								            	@endif

								            	@if($post->township == 'Kyunhla')
								            		ကၽြန္းလွ
								            	@endif

								            	@if($post->township == 'Lahe')
								            		လဟယ္
								            	@endif

								            	@if($post->township == 'Mawlaik')
								            		ေမာ္လိုက္
								            	@endif

								            	@if($post->township == 'Mingin')
								            		မင္းကင္း
								            	@endif

								            	@if($post->township == 'Myaung')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myinmu')
								            		ျမင္းမူ
								            	@endif

								            	@if($post->township == 'Nanyun')
								            		နန္းယြန္း
								            	@endif

								            	@if($post->township == 'Pale')
								            		ပုလဲ
								            	@endif

								            	@if($post->township == 'Paungbyin')
								            		ေဖာင္းျပင္
								            	@endif

								            	@if($post->township == 'Pinlebu')
								            		ပင္လယ္ဘူး
								            	@endif

								            	@if($post->township == 'Salingyi')
								            		ဆားလင္းႀကီး
								            	@endif

								            	@if($post->township == 'Tamu')
								            		တမူး
								            	@endif

								            	@if($post->township == 'Taze')
								            		တန္႔ဆည္
								            	@endif

								            	@if($post->township == 'Tigyaing')
								            		ထီးခ်ိဳင့္
								            	@endif

								            	@if($post->township == 'Wetlet')
								            		ဝက္လက္
								            	@endif

								            	@if($post->township == 'Wuntho')
								            		ဝန္းသို
								            	@endif

								            	@if($post->township == 'YeU')
								            		ေရဦး
								            	@endif

								            	@if($post->township == 'Yinmabin')
								            		ယင္းမာပင္
								            	@endif


								            	<!-- Tanintharyi's Townships -->
								            	<!-- Tanintharyi Region (9) -->

								            	@if($post->township == 'Dawei')
								            		ထားဝယ္
								            	@endif

								            	@if($post->township == 'Kawthoung')
								            		ေကာ့ေသာင္း
								            	@endif

								            	@if($post->township == 'Myeik')
								            		ၿမိတ္
								            	@endif

								            	@if($post->township == 'Bokpyin')
								            		ဘုတ္ျပင္း
								            	@endif

								            	@if($post->township == 'Kyunsu')
								            		ကၽြန္းစု
								            	@endif

								            	@if($post->township == 'Palaw')
								            		ပူေလာ
								            	@endif

								            	@if($post->township == 'Tanintharyi')
								            		တနသၤာရီ
								            	@endif

								            	@if($post->township == 'Thayetchaung')
								            		သရက္ေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yebyu')
								            		ေရျဖဴ
								            	@endif


								            	<!-- Shan's Townships -->
								            	<!-- Shan State (53) -->

								            	@if($post->township == 'Taunggyi')
								            		ေတာင္ႀကီး
								            	@endif

								            	@if($post->township == 'Kengtung')
								            		က်ိဳင္းတံု
								            	@endif

								            	@if($post->township == 'Tachileik')
								            		တာခ်ီလိတ္
								            	@endif

								            	@if($post->township == 'Hsipaw')
								            		သီေပါ
								            	@endif

								            	@if($post->township == 'Kyuakme')
								            		ေက်ာက္မဲ
								            	@endif

								            	@if($post->township == 'Lashio')
								            		လား႐ႈိး
								            	@endif

								            	@if($post->township == 'Muse')
								            		မူဆယ္
								            	@endif

								            	@if($post->township == 'Nawnghkio')
								            		ေနာင္ခ်ိဳ
								            	@endif

								            	@if($post->township == 'Hopong')
								            		ဟိုပံုး
								            	@endif

								            	@if($post->township == 'Kalaw')
								            		ကေလာ
								            	@endif

								            	@if($post->township == 'Loilen')
								            		လိြဳင္လင္
								            	@endif

								            	@if($post->township == 'Nyaungshwe')
								            		ေညာင္ေရႊ
								            	@endif

								            	@if($post->township == 'Pindaya')
								            		ပင္းတယ
								            	@endif

								            	@if($post->township == 'Pinlaung')
								            		ပင္ေလာင္း
								            	@endif

								            	@if($post->township == 'Matman')
								            		မက္မန္း
								            	@endif

								            	@if($post->township == 'Monghpyak')
								            		မိုင္းျဖတ္
								            	@endif

								            	@if($post->township == 'Monghsat')
								            		မိုင္းဆတ္
								            	@endif

								            	@if($post->township == 'Mongkhet')
								            		မိုင္းခတ္
								            	@endif

								            	@if($post->township == 'Mongla')
								            		မိုင္းလား
								            	@endif

								            	@if($post->township == 'Mongping')
								            		မိုင္းျပင္း
								            	@endif

								            	@if($post->township == 'Mongton')
								            		မိုင္းတုန္း
								            	@endif

								            	@if($post->township == 'Mongyang')
								            		မိုင္းယန္း
								            	@endif
								            	
								            	@if($post->township == 'Mongyawng')
								            		မိုင္းေယာင္း
								            	@endif

								            	@if($post->township == 'Hopang')
								            		ဟိုပန္
								            	@endif

								            	@if($post->township == 'Hseni')
								            		သိႏၷီ
								            	@endif

								            	@if($post->township == 'Konkyan')
								            		ကုန္းၾကမ္း
								            	@endif

								            	@if($post->township == 'Kunlong')
								            		ကြမ္းလံု
								            	@endif

								            	@if($post->township == 'Kutkai')
								            		ကြတ္ခိုင္
								            	@endif

								            	@if($post->township == 'Laukkaing')
								            		ေလာက္ကိုင္
								            	@endif

								            	@if($post->township == 'Mabein')
								            		မဘိန္း
								            	@endif

								            	@if($post->township == 'Mongmao')
								            		မိုင္းေမာ
								            	@endif

								            	@if($post->township == 'Mongmit')
								            		မိုးမိတ္
								            	@endif

								            	@if($post->township == 'Mongyai')
								            		မိုင္းရယ္
								            	@endif

								            	@if($post->township == 'Namhsan')
								            		နမ့္ဆန္
								            	@endif

								            	@if($post->township == 'Namtu')
								            		နမၼတူ
								            	@endif

								            	@if($post->township == 'Nanhkan')
								            		နမ့္ခမ္း
								            	@endif

								            	@if($post->township == 'Pangsang')
								            		ပန္ဆန္း
								            	@endif

								            	@if($post->township == 'Pangwaun')
								            		ပန္ဝိုင္
								            	@endif

								            	@if($post->township == 'Tangyan')
								            		တန္႔ယန္း
								            	@endif

								            	@if($post->township == 'Hsihseng')
								            		ဆီဆိုင္
								            	@endif

								            	@if($post->township == 'Kunhing')
								            		ကြန္ဟိန္း
								            	@endif

								            	@if($post->township == 'Kyethi')
								            		ေက်းသီး
								            	@endif

								            	@if($post->township == 'Laihka')
								            		လဲခ်ား
								            	@endif

								            	@if($post->township == 'Langkho')
								            		လင္းေခး
								            	@endif

								            	@if($post->township == 'Lawksawk')
								            		ရပ္ေစာက္
								            	@endif

								            	@if($post->township == 'Mawkmai')
								            		ေမာက္မယ္
								            	@endif

								            	@if($post->township == 'Monghsu')
								            		မိုင္း႐ႈး
								            	@endif

								            	@if($post->township == 'Mongkaung')
								            		မိုင္းေကာင္း
								            	@endif

								            	@if($post->township == 'Mongnai')
								            		မိုးနဲ
								            	@endif

								            	@if($post->township == 'Mongpan')
								            		မိုင္းပန္
								            	@endif

								            	@if($post->township == 'Nansang')
								            		နမ့္စန္
								            	@endif

								            	@if($post->township == 'Pekon')
								            		ဖယ္ခံု
								            	@endif

								            	@if($post->township == 'Ywangan')
								            		ရြာငံ
								            	@endif


								            	<!-- Kayin's Townships -->
								            	<!-- Kayin State (7) -->

								            	@if($post->township == 'HpaAn')
								            		ဘားအံ
								            	@endif

								            	@if($post->township == 'Kawkareik')
								            		ေကာ့ကရိတ္
								            	@endif

								            	@if($post->township == 'Myawaddy')
								            		ျမဝတီ
								            	@endif

								            	@if($post->township == 'Thandaung')
								            		သံေတာင္
								            	@endif

								            	@if($post->township == 'Hlaingbwe')
								            		လိႈင္းဘြဲ ႔
								            	@endif

								            	@if($post->township == 'Hpapun')
								            		ဖာပြန္
								            	@endif

								            	@if($post->township == 'KyainSeikgyi')
								            		ၾကာအင္းဆိပ္ႀကီး
								            	@endif


								            	<!-- Mon's Townships -->
								            	<!-- Mon State (10) -->

								            	@if($post->township == 'Kyaikto')
								            		က်ိဳက္ထို
								            	@endif

								            	@if($post->township == 'Mawlamyine')
								            		ေမာ္လၿမိဳင္
								            	@endif

								            	@if($post->township == 'Thaton')
								            		သထံု
								            	@endif

								            	@if($post->township == 'Bilin')
								            		ဘီးလင္း
								            	@endif

								            	@if($post->township == 'Chaungzon')
								            		ေခ်ာင္းဆံု
								            	@endif

								            	@if($post->township == 'Kyaikmaraw')
								            		က်ိဳက္မေရာ
								            	@endif

								            	@if($post->township == 'Mudon')
								            		မုဒံု
								            	@endif

								            	@if($post->township == 'Paung')
								            		ေပါင္
								            	@endif

								            	@if($post->township == 'Thanbyuzayat')
								            		သံျဖဴဇရပ္
								            	@endif

								            	@if($post->township == 'Ye')
								            		ေရး
								            	@endif


								            	<!-- Rakhine's Townships -->
								            	<!-- Rakhine State (17) -->

								            	@if($post->township == 'Sittwe')
								            		စစ္ေတြ
								            	@endif

								            	@if($post->township == 'Thandwe')
								            		သံတြဲ
								            	@endif

								            	@if($post->township == 'Toungup')
								            		ေတာင္ကုတ္
								            	@endif

								            	@if($post->township == 'Ann')
								            		အမ္း
								            	@endif

								            	@if($post->township == 'Buthidaung')
								            		ဘူးသီးေတာင္
								            	@endif

								            	@if($post->township == 'Gwa')
								            		ဂြ
								            	@endif

								            	@if($post->township == 'Kyaukpyu')
								            		ေက်ာက္ျဖဴ
								            	@endif

								            	@if($post->township == 'Kyauktaw')
								            		ေက်ာက္ေတာ္
								            	@endif

								            	@if($post->township == 'Maungdaw')
								            		ေမာင္ေတာ
								            	@endif

								            	@if($post->township == 'Minbya')
								            		မင္းျပား
								            	@endif

								            	@if($post->township == 'MraukU')
								            		ေျမာက္ဦး
								            	@endif

								            	@if($post->township == 'Munaung')
								            		မာန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myebon')
								            		ေျမပံု
								            	@endif

								            	@if($post->township == 'Pauktaw')
								            		ေပါက္ေတာ
								            	@endif

								            	@if($post->township == 'Ponnagyun')
								            		ပုဏၰားကၽြန္း
								            	@endif

								            	@if($post->township == 'Ramree')
								            		ရမ္းၿဗဲ
								            	@endif

								            	@if($post->township == 'Rathedaung')
								            		ရေသ့ေတာင္
								            	@endif


								            	<!-- Chin's Townships -->
								            	<!-- Chin State (9) -->

								            	@if($post->township == 'Hakha')
								            		ဟားခါး
								            	@endif

								            	@if($post->township == 'Mindat')
								            		မင္းတပ္
								            	@endif

								            	@if($post->township == 'Falam')
								            		ဖလန္း
								            	@endif

								            	@if($post->township == 'Htantlang')
								            		ထန္တလန္
								            	@endif

								            	@if($post->township == 'Kanpetlet')
								            		ကန္ပက္လက္
								            	@endif

								            	@if($post->township == 'Madupi')
								            		မတူပီ
								            	@endif

								            	@if($post->township == 'Paletwa')
								            		ပလက္ဝ
								            	@endif

								            	@if($post->township == 'Tiddim')
								            		တီးတိန္
								            	@endif

								            	@if($post->township == 'Tonzang')
								            		တြမ္းဇံ
								            	@endif


								            	<!-- Kachin's Townships -->
								            	<!-- Kachin State (17) -->

								            	@if($post->township == 'Myitkyina')
								            		ျမစ္ႀကီးနား
								            	@endif

								            	@if($post->township == 'PutaO')
								            		ပူတာအို
								            	@endif

								            	@if($post->township == 'Bhamo')
								            		ဗန္းေမာ္
								            	@endif

								            	@if($post->township == 'Hpakan')
								            		ဖားကန္႔
								            	@endif

								            	@if($post->township == 'Mogaung')
								            		မိုးေကာင္း
								            	@endif

								            	@if($post->township == 'Mohnyin')
								            		မိုးၫွင္း
								            	@endif

								            	@if($post->township == 'Momauk')
								            		မိုးေမာက္
								            	@endif

								            	@if($post->township == 'Shwegu')
								            		ေရႊကူ
								            	@endif

								            	@if($post->township == 'Injangyang')
								            		အင္ဂ်န္းယန္
								            	@endif

								            	@if($post->township == 'Kawnglanghpu')
								            		ေခါင္လံဖူး
								            	@endif

								            	@if($post->township == 'Machanbaw')
								            		မခ်မ္းေဘာ
								            	@endif

								            	@if($post->township == 'Mansi')
								            		မံစီ
								            	@endif

								            	@if($post->township == 'Nogmung')
								            		ေနာင္မြန္း
								            	@endif

								            	@if($post->township == 'Sumprabum')
								            		ဆြမ္ပရာဘြမ္
								            	@endif

								            	@if($post->township == 'Tanai')
								            		တႏိုင္း
								            	@endif

								            	@if($post->township == 'Tsawlaw')
								            		ေဆာ့ေလာ္
								            	@endif

								            	@if($post->township == 'Waingmaw')
								            		ဝိုင္းေမာ္
								            	@endif


								            	<!-- Kayah's Townships -->
								            	<!-- Kayah State (7) -->

								            	@if($post->township == 'Loikaw')
								            		လိြဳင္ေကာ္
								            	@endif

								            	@if($post->township == 'Bawlakhe')
								            		ေဘာလခဲ
								            	@endif

								            	@if($post->township == 'Demoso')
								            		ဒီေမာဆို
								            	@endif

								            	@if($post->township == 'Hpasawng')
								            		ဖားေဆာင္း
								            	@endif

								            	@if($post->township == 'Hpruso')
								            		ဖ႐ႈးဆိုး
								            	@endif

								            	@if($post->township == 'Mese')
								            		မယ္ဆဲ့
								            	@endif

								            	@if($post->township == 'Shadaw')
								            		ရွားေတာ
								            	@endif


								            	&nbsp;,&nbsp;&nbsp;


								            	@if($post->region == 'Yangon')
								            		ရန္ကုန္တိုင္း
								            	@endif

								            	@if($post->region == 'Mandalay')
								            		မႏၱေလးတိုင္း
								            	@endif

								            	@if($post->region == 'Bago')
								            		ပဲခူးတိုင္း
								            	@endif

								            	@if($post->region == 'Ayeyarwady')
								            		ဧရာဝတီတိုင္း
								            	@endif

								            	@if($post->region == 'Magway')
								            		မေကြးတိုင္း
								            	@endif

								            	@if($post->region == 'Sagaing')
								            		စစ္ကိုင္းတိုင္း
								            	@endif

								            	@if($post->region == 'Tanintharyi')
								            		တနသၤာရီတိုင္း
								            	@endif

								            	@if($post->region == 'Shan')
								            		ရွမ္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayin')
								            		ကရင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Mon')
								            		မြန္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Rakhine')
								            		ရခိုင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Chin')
								            		ခ်င္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kachin')
								            		ကခ်င္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayah')
								            		ကယားျပည္နယ္
								            	@endif
									           </span>
				                                <p class="mt-3">
				                                    	@if($post->type == 'Apartment')
			                                		တိုက္ခန္း
			                                	@endif

			                                	@if($post->type == 'Condo')
			                                		ကြန္ဒို
			                                	@endif

			                                	@if($post->type == 'House')
			                                		လံုးခ်င္းအိမ္
			                                	@endif

			                                	@if($post->type == 'Land')
			                                		ေျမကြက္ ၊ ျခံကြက္
			                                	@endif

			                                	@if($post->type == 'Office')
			                                		ရုံးခန္း
			                                	@endif

			                                	@if($post->type == 'Shop')
			                                		ဆိုင္ခန္း
			                                	@endif

			                                	@if($post->type == 'Industry')
			                                		စက္မှုဇုန္ ၊ ဂိုေဒါင္
			                                	@endif

			                                	@if($post->type == 'Others')
			                                		အျခား
			                                	@endif
				                                    </p>
				                                    <p class="mt-2">က်ပ္&nbsp;&nbsp;{{$post->price}}&nbsp;သိန္း</p>
				                                    <span>{{$post->bedroom}}&nbsp;<i class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i class="fas fa-bath"></i></span>
				                                    <span class="float-right"><i class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
				                                    @if($post->specialPost == "Yes")
				                                        <span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">အထူးေျကာ္ျငာ</span>
				                                    @endif
								            	</div>
								           	</div>
							         	</div>
							        </div>
							    </div>
							</a>
						@endforeach
		       		@endif
		       	</div>
		       	@foreach(session('normal') as $post)
		            <div class="col-md-10">
						<a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-10" id="myCard">
							    <div class="card mt-5">
							        @if(unserialize($post->imgs) == null)
							            <div class="row">
							               	<div class="col-md-6">
							                	<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img></div>
							                </div>
							       	@endif
							        @if(unserialize($post->imgs) != null)
							            <div class="row">
							            	<div class="col-md-6">
							            		<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
							            	</div>
							        @endif
								        <div class="col-md-6">
								           	<div class="card-body">
									            <b><span class="card-title" style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
                                                <br><br>
                                                
                                                <span>

									           	<!-- Yangon's Townships -->
								            	<!-- Yangon Region (44) -->


								            	@if($post->township == 'Lanmadaw')
								            		လမ္းမေတာ္
								            	@endif

								            	@if($post->township == 'Latha')
								            		လသာ
								            	@endif

								            	@if($post->township == 'Kyauktada')
								            		ေက်ာက္တံတား
								            	@endif

								            	@if($post->township == 'Pabedan')
								            		ပန္းပဲတန္း
								            	@endif

								            	@if($post->township == 'Pazundaung')
								            		ပုဇြန္ေတာင္
								            	@endif

								            	@if($post->township == 'Ahlone')
								            		အလံု
								            	@endif

								            	@if($post->township == 'Kyeemyindaing')
								            		ၾကည့္ျမင္တိုင္
								            	@endif

								            	@if($post->township == 'Sanchaung')
								            		စမ္းေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Bahan')
								            		ဗဟန္း
								            	@endif

								            	@if($post->township == 'Botahtaung')
								            		ဗိုလ္တေထာင္
								            	@endif

								            	@if($post->township == 'Mingalartaungnyunt')
								            		မဂၤလာေတာင္ၫြန္႔
								            	@endif

								            	@if($post->township == 'Tamwe')
								            		တာေမြ
								            	@endif

								            	@if($post->township == 'Yankin')
								            		ရန္ကင္း
								            	@endif

								            	@if($post->township == 'Dagon')
								            		ဒဂံု
								            	@endif

								            	@if($post->township == 'DagonEast')
								            		ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonNorth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSouth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSeik')
								            		ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း
								            	@endif

								            	@if($post->township == 'Kamaryut')
								            		ကမာရြတ္
								            	@endif

								            	@if($post->township == 'Insein')
								            		အင္းစိန္
								            	@endif

								            	@if($post->township == 'Hlaing')
								            		လိႈင္
								            	@endif

								            	@if($post->township == 'Hlaingtharyar')
								            		လိႈင္သာယာ
								            	@endif

								            	@if($post->township == 'Mayangon')
								            		မရမ္းကုန္း
								            	@endif

								            	@if($post->township == 'Mingaladon')
								            		မဂၤလာဒံု
								            	@endif

								            	@if($post->township == 'NorthOkkalapa')
								            		ေျမာက္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'SouthOkkalapa')
								            		ေတာင္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'Thingangyun')
								            		သဃၤန္းကၽြန္း
								            	@endif

								            	@if($post->township == 'Thaketa')
								            		သာေကတ
								            	@endif

								            	@if($post->township == 'Thanlyin')
								            		သံလ်င္
								            	@endif

								            	@if($post->township == 'Dala')
								            		ဒလ
								            	@endif

								            	@if($post->township == 'Dawbon')
								            		ေဒါပံု
								            	@endif

								            	@if($post->township == 'Hmawbi')
								            		ေမွာ္ဘီ
								            	@endif

								            	@if($post->township == 'Hlegu')
								            		လွည္းကူး
								            	@endif

								            	@if($post->township == 'Htantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Kawhmu')
								            		ေကာ့မႉး
								            	@endif

								            	@if($post->township == 'Kayan')
								            		ခရမ္း
								            	@endif

								            	@if($post->township == 'Kungyangon')
								            		ကြမ္းၿခံကုန္း
								            	@endif

								            	@if($post->township == 'Shwepyithar')
								            		ေရႊျပည္သာ
								            	@endif

								            	@if($post->township == 'Taikkyi')
								            		တိုက္ႀကီး
								            	@endif

								            	@if($post->township == 'Thongwa')
								            		သံုးခြ
								            	@endif

								            	@if($post->township == 'Twantay')
								            		တြံ ႔ေတး
								            	@endif

								            	@if($post->township == 'Kyauktan')
								            		ေက်ာက္တန္း
								            	@endif

								            	@if($post->township == 'Seikgyikanaungto')
								            		ဆိပ္ႀကီးခေနာင္တို
								            	@endif

								            	@if($post->township == 'PalaeMyothit')
								            		ပုလဲၿမိဳ ႔သစ္
								            	@endif


								            	<!-- Mandalay's Townships -->
								            	<!-- Mandalay Region (36) -->


								            	@if($post->township == 'AungMyayTharZan')
								            		ေအာင္ေျမသာဇံ
								            	@endif

								            	@if($post->township == 'ChanAyeTharZan')
								            		ခ်မ္းေအးသာဇံ
								            	@endif

								            	@if($post->township == 'MaharAungMyay')
								            		မဟာေအာင္ေျမ
								            	@endif

								            	@if($post->township == 'ChanMyaTharSi')
								            		ခ်မ္းျမသာစည္
								            	@endif

								            	@if($post->township == 'PyiGyiTanKon')
								            		ျပည္ႀကီးတံခြန္
								            	@endif

								            	@if($post->township == 'Amarapura')
								            		အမရပူရ
								            	@endif

								            	@if($post->township == 'PaTheinGyi')
								            		ပုသိမ္ႀကီး
								            	@endif

								            	@if($post->township == 'NayPyiTaw')
								            		ေနျပည္ေတာ္
								            	@endif

								            	@if($post->township == 'Pyinmana')
								            		ပ်ဥ္းမနား
								            	@endif

								            	@if($post->township == 'Tatkon')
								            		တပ္ကုန္း
								            	@endif

								            	@if($post->township == 'Lewe')
								            		လယ္ေဝး
								            	@endif

								            	@if($post->township == 'Dekkhinathiri')
								            		ဒကၡိဏသီရိ
								            	@endif

								            	@if($post->township == 'Ottarathiri')
								            		ဥတၱရသီရိ
								            	@endif

								            	@if($post->township == 'Pobbathiri')
								            		ပုပၺသီရိ
								            	@endif

								            	@if($post->township == 'Zabuthiri')
								            		ဇမၼူသီရိ
								            	@endif

								            	@if($post->township == 'Zeyathiri')
								            		ေဇယ်ာသီရိ
								            	@endif

								            	@if($post->township == 'PyinOoLwin')
								            		ျပင္ဦးလြင္
								            	@endif

								            	@if($post->township == 'Madaya')
								            		မတၱရာ
								            	@endif

								            	@if($post->township == 'Singu')
								            		စဥ့္ကူး
								            	@endif

								            	@if($post->township == 'Thabeikkyin')
								            		သပိတ္က်င္း
								            	@endif

								            	@if($post->township == 'Mogok')
								            		မိုးကုတ္
								            	@endif

								            	@if($post->township == 'Kyaukpadaung')
								            		ေက်ာက္ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Kyaukse')
								            		ေက်ာက္ဆည္
								            	@endif

								            	@if($post->township == 'Sintgaing')
								            		စဥ့္ကိုင္
								            	@endif

								            	@if($post->township == 'Myittha')
								            		ျမစ္သား
								            	@endif

								            	@if($post->township == 'TadaU')
								            		တံတားဦး
								            	@endif

								            	@if($post->township == 'Myingyan')
								            		ျမင္းၿခံ
								            	@endif

								            	@if($post->township == 'Thaungtha')
								            		ေတာင္သာ
								            	@endif

								            	@if($post->township == 'Natogyi')
								            		ႏြားထိုးႀကီး
								            	@endif

								            	@if($post->township == 'Nyaung-U')
								            		ေညာင္ဦး
								            	@endif

								            	@if($post->township == 'Meiktila')
								            		မိတၳီလာ
								            	@endif

								            	@if($post->township == 'Mahlaing')
								            		မလႈိင္
								            	@endif

								            	@if($post->township == 'Thazi')
								            		သာစည္
								            	@endif

								            	@if($post->township == 'Wundwin')
								            		ဝမ္းတြင္း
								            	@endif

								            	@if($post->township == 'Pyawbwe')
								            		ေပ်ာ္ဘြယ္
								            	@endif

								            	@if($post->township == 'Yamethin')
								            		ရမည္းသင္း
								            	@endif


								            	<!-- Bago's Townships -->
								            	<!-- Bago Region (29) -->


								            	@if($post->township == 'Bago')
								            		ပဲခူး
								            	@endif

								            	@if($post->township == 'DaikU')
								            		ဒိုက္ဦး
								            	@endif

								            	@if($post->township == 'Kawa')
								            		ကဝ
								            	@endif

								            	@if($post->township == 'Thanatpin')
								            		သနပ္ပင္
								            	@endif

								            	@if($post->township == 'Waw')
								            		ေဝါ
								            	@endif

								            	@if($post->township == 'Nyaunglebin')
								            		ေညာင္ေလးပင္
								            	@endif

								            	@if($post->township == 'Shwegyin')
								            		ေရႊက်င္
								            	@endif

								            	@if($post->township == 'Pyay')
								            		ျပည္
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Thegon')
								            		သဲကုန္း
								            	@endif

								            	@if($post->township == 'Shwedaung')
								            		ေရႊေတာင္
								            	@endif

								            	@if($post->township == 'Padaung')
								            		ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Paungde')
								            		ေပါင္းတည္
								            	@endif

								            	@if($post->township == 'Nattalin')
								            		နတ္တလင္း
								            	@endif

								            	@if($post->township == 'Zigon')
								            		ဇီးကုန္း
								            	@endif

								            	@if($post->township == 'Tharrawaddy')
								            		သာယာဝတီ
								            	@endif

								            	@if($post->township == 'Gyobingauk')
								            		ႀကိဳ ႔ပင္ေကာက္
								            	@endif

								            	@if($post->township == 'Letpadan')
								            		လက္ပံတန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Monyo')
								            		မိုးညိဳ
								            	@endif

								            	@if($post->township == 'Okpho')
								            		အုတ္ဖို
								            	@endif

								            	@if($post->township == 'Taungoo')
								            		ေတာင္ငူ
								            	@endif

								            	@if($post->township == 'Oktwin')
								            		အုတ္တြင္း
								            	@endif

								            	@if($post->township == 'Tantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Yedashe')
								            		ေရတာရွည္
								            	@endif

								            	@if($post->township == 'Pyu')
								            		ျဖဴ း
								            	@endif

								            	@if($post->township == 'Kyauktaga')
								            		ေက်ာက္တံခါး
								            	@endif

								            	@if($post->township == 'Kyaukkyi')
								            		ေက်ာက္ႀကီး
								            	@endif

								            	@if($post->township == 'HpaYarGyi')
								            		ဘုရားႀကီး
								            	@endif


								            	<!-- Ayeyarwady's Townships -->
								            	<!-- Ayeyarwady Region (25) -->


								            	@if($post->township == 'Bogale')
								            		ဘိုကေလး
								            	@endif

								            	@if($post->township == 'Danubyu')
								            		ဓႏုျဖဴ
								            	@endif

								            	@if($post->township == 'Einme')
								            		အိမ္မဲ
								            	@endif

								            	@if($post->township == 'Hinthada')
								            		ဟသၤာတ
								            	@endif

								            	@if($post->township == 'Ingapu')
								            		အဂၤပူ
								            	@endif

								            	@if($post->township == 'Kangyidaunt')
								            		ကန္ႀကီးေထာင့္
								            	@endif

								            	@if($post->township == 'Kyaiklat')
								            		က်ိဳက္လတ္
								            	@endif

								            	@if($post->township == 'Kyangin')
								            		ႀကံခင္း
								            	@endif

								            	@if($post->township == 'Kyaunggon')
								            		ေက်ာင္းကုန္း
								            	@endif

								            	@if($post->township == 'Kyonpyaw')
								            		က်ံဳေပ်ာ္
								            	@endif

								            	@if($post->township == 'Labutta')
								            		လပြတၱာ
								            	@endif

								            	@if($post->township == 'Lemyethna')
								            		ေလးမ်က္ႏွာ
								            	@endif

								            	@if($post->township == 'Maubin')
								            		မအူပင္
								            	@endif

								            	@if($post->township == 'Mawlamyinegyun')
								            		ေမာ္လၿမိဳင္ကၽြန္း
								            	@endif

								            	@if($post->township == 'Myanaung')
								            		ျမန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myaungmya')
								            		ေျမာင္းျမ
								            	@endif

								            	@if($post->township == 'Ngapudaw')
								            		ငပုေတာ
								            	@endif

								            	@if($post->township == 'Nyaungdon')
								            		ေညာင္တုန္း
								            	@endif

								            	@if($post->township == 'Pantanaw')
								            		ပန္းတေနာ္
								            	@endif

								            	@if($post->township == 'Pathein')
								            		ပုသိမ္
								            	@endif

								            	@if($post->township == 'Pyapon')
								            		ဖ်ာပံု
								            	@endif

								            	@if($post->township == 'Thabaung')
								            		သာေပါင္း
								            	@endif

								            	@if($post->township == 'Wakema')
								            		ဝါးခယ္မ
								            	@endif

								            	@if($post->township == 'Yegyi')
								            		ေရၾကည္
								            	@endif

								            	@if($post->township == 'Zalun')
								            		ဇလြန္
								            	@endif


								            	<!-- Magway's Townships -->
								            	<!-- Magway Region (25) -->


								            	@if($post->township == 'Aunglan')
								            		ေအာင္လံ
								            	@endif

								            	@if($post->township == 'Chauk')
								            		ေခ်ာက္
								            	@endif

								            	@if($post->township == 'Gangaw')
								            		ဂန္႔ေဂါ
								            	@endif

								            	@if($post->township == 'Kamma')
								            		ကံမ
								            	@endif

								            	@if($post->township == 'Magway')
								            		မေကြး
								            	@endif

								            	@if($post->township == 'Minbu')
								            		မင္းဘူး
								            	@endif

								            	@if($post->township == 'Mindon')
								            		မင္းတုန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Myaing')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myothit')
								            		ၿမိဳ ႔သစ္
								            	@endif

								            	@if($post->township == 'Natmauk')
								            		နတ္ေမာက္
								            	@endif

								            	@if($post->township == 'Ngape')
								            		ငဖဲ
								            	@endif

								            	@if($post->township == 'Pakokku')
								            		ပခုကၠဴ
								            	@endif

								            	@if($post->township == 'Pauk')
								            		ေပါက္
								            	@endif

								            	@if($post->township == 'Pwintbyu')
								            		ပြင့္ျဖဴ
								            	@endif

								            	@if($post->township == 'Salin')
								            		စလင္း
								            	@endif

								            	@if($post->township == 'Saw')
								            		ေဆာ
								            	@endif

								            	@if($post->township == 'Seikphyu')
								            		ဆိပ္ျဖဴ
								            	@endif

								            	@if($post->township == 'Sidoktaya')
								            		ေစတုတၱရာ
								            	@endif

								            	@if($post->township == 'Sinbaungwe')
								            		ဆင္ေပါင္ဝဲ
								            	@endif

								            	@if($post->township == 'Taungdwingyi')
								            		ေတာင္တြင္းႀကီး
								            	@endif

								            	@if($post->township == 'Thayet')
								            		သရပ္
								            	@endif

								            	@if($post->township == 'Tilin')
								            		ထီးလင္း
								            	@endif

								            	@if($post->township == 'Yenangyaung')
								            		ေရနံေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yesagyo')
								            		ေရစႀကိဳ
								            	@endif


								            	<!-- Sagaing's Townships -->
								            	<!-- Sagaing Region (36) -->

								            	@if($post->township == 'Sagaing')
								            		စစ္ကိုင္း
								            	@endif

								            	@if($post->township == 'Monywa')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Shwebo')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Tabayin')
								            		ဒီပဲယင္း
								            	@endif

								            	@if($post->township == 'Katha')
								            		ကသာ
								            	@endif

								            	@if($post->township == 'Ayadaw')
								            		အရာေတာ္
								            	@endif

								            	@if($post->township == 'Banmauk')
								            		ဗန္းေမာက္
								            	@endif

								            	@if($post->township == 'Budalin')
								            		မုတလင္
								            	@endif

								            	@if($post->township == 'ChaungU')
								            		ေခ်ာင္ဦး
								            	@endif

								            	@if($post->township == 'Hkamti')
								            		ခႏၱီး
								            	@endif

								            	@if($post->township == 'Homalin')
								            		ဟုမၼလင္း
								            	@endif

								            	@if($post->township == 'Indaw')
								            		အင္းေတာ္
								            	@endif

								            	@if($post->township == 'Kale')
								            		ကေလး
								            	@endif

								            	@if($post->township == 'Kalewa')
								            		ကေလးဝ
								            	@endif

								            	@if($post->township == 'kanbalu')
								            		ကန္႔ဘလူ
								            	@endif

								            	@if($post->township == 'Kani')
								            		ကနီး
								            	@endif

								            	@if($post->township == 'Kawlin')
								            		ေကာလင္း
								            	@endif

								            	@if($post->township == 'KhinU')
								            		ခင္ဦး
								            	@endif

								            	@if($post->township == 'Kyunhla')
								            		ကၽြန္းလွ
								            	@endif

								            	@if($post->township == 'Lahe')
								            		လဟယ္
								            	@endif

								            	@if($post->township == 'Mawlaik')
								            		ေမာ္လိုက္
								            	@endif

								            	@if($post->township == 'Mingin')
								            		မင္းကင္း
								            	@endif

								            	@if($post->township == 'Myaung')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myinmu')
								            		ျမင္းမူ
								            	@endif

								            	@if($post->township == 'Nanyun')
								            		နန္းယြန္း
								            	@endif

								            	@if($post->township == 'Pale')
								            		ပုလဲ
								            	@endif

								            	@if($post->township == 'Paungbyin')
								            		ေဖာင္းျပင္
								            	@endif

								            	@if($post->township == 'Pinlebu')
								            		ပင္လယ္ဘူး
								            	@endif

								            	@if($post->township == 'Salingyi')
								            		ဆားလင္းႀကီး
								            	@endif

								            	@if($post->township == 'Tamu')
								            		တမူး
								            	@endif

								            	@if($post->township == 'Taze')
								            		တန္႔ဆည္
								            	@endif

								            	@if($post->township == 'Tigyaing')
								            		ထီးခ်ိဳင့္
								            	@endif

								            	@if($post->township == 'Wetlet')
								            		ဝက္လက္
								            	@endif

								            	@if($post->township == 'Wuntho')
								            		ဝန္းသို
								            	@endif

								            	@if($post->township == 'YeU')
								            		ေရဦး
								            	@endif

								            	@if($post->township == 'Yinmabin')
								            		ယင္းမာပင္
								            	@endif


								            	<!-- Tanintharyi's Townships -->
								            	<!-- Tanintharyi Region (9) -->

								            	@if($post->township == 'Dawei')
								            		ထားဝယ္
								            	@endif

								            	@if($post->township == 'Kawthoung')
								            		ေကာ့ေသာင္း
								            	@endif

								            	@if($post->township == 'Myeik')
								            		ၿမိတ္
								            	@endif

								            	@if($post->township == 'Bokpyin')
								            		ဘုတ္ျပင္း
								            	@endif

								            	@if($post->township == 'Kyunsu')
								            		ကၽြန္းစု
								            	@endif

								            	@if($post->township == 'Palaw')
								            		ပူေလာ
								            	@endif

								            	@if($post->township == 'Tanintharyi')
								            		တနသၤာရီ
								            	@endif

								            	@if($post->township == 'Thayetchaung')
								            		သရက္ေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yebyu')
								            		ေရျဖဴ
								            	@endif


								            	<!-- Shan's Townships -->
								            	<!-- Shan State (53) -->

								            	@if($post->township == 'Taunggyi')
								            		ေတာင္ႀကီး
								            	@endif

								            	@if($post->township == 'Kengtung')
								            		က်ိဳင္းတံု
								            	@endif

								            	@if($post->township == 'Tachileik')
								            		တာခ်ီလိတ္
								            	@endif

								            	@if($post->township == 'Hsipaw')
								            		သီေပါ
								            	@endif

								            	@if($post->township == 'Kyuakme')
								            		ေက်ာက္မဲ
								            	@endif

								            	@if($post->township == 'Lashio')
								            		လား႐ႈိး
								            	@endif

								            	@if($post->township == 'Muse')
								            		မူဆယ္
								            	@endif

								            	@if($post->township == 'Nawnghkio')
								            		ေနာင္ခ်ိဳ
								            	@endif

								            	@if($post->township == 'Hopong')
								            		ဟိုပံုး
								            	@endif

								            	@if($post->township == 'Kalaw')
								            		ကေလာ
								            	@endif

								            	@if($post->township == 'Loilen')
								            		လိြဳင္လင္
								            	@endif

								            	@if($post->township == 'Nyaungshwe')
								            		ေညာင္ေရႊ
								            	@endif

								            	@if($post->township == 'Pindaya')
								            		ပင္းတယ
								            	@endif

								            	@if($post->township == 'Pinlaung')
								            		ပင္ေလာင္း
								            	@endif

								            	@if($post->township == 'Matman')
								            		မက္မန္း
								            	@endif

								            	@if($post->township == 'Monghpyak')
								            		မိုင္းျဖတ္
								            	@endif

								            	@if($post->township == 'Monghsat')
								            		မိုင္းဆတ္
								            	@endif

								            	@if($post->township == 'Mongkhet')
								            		မိုင္းခတ္
								            	@endif

								            	@if($post->township == 'Mongla')
								            		မိုင္းလား
								            	@endif

								            	@if($post->township == 'Mongping')
								            		မိုင္းျပင္း
								            	@endif

								            	@if($post->township == 'Mongton')
								            		မိုင္းတုန္း
								            	@endif

								            	@if($post->township == 'Mongyang')
								            		မိုင္းယန္း
								            	@endif
								            	
								            	@if($post->township == 'Mongyawng')
								            		မိုင္းေယာင္း
								            	@endif

								            	@if($post->township == 'Hopang')
								            		ဟိုပန္
								            	@endif

								            	@if($post->township == 'Hseni')
								            		သိႏၷီ
								            	@endif

								            	@if($post->township == 'Konkyan')
								            		ကုန္းၾကမ္း
								            	@endif

								            	@if($post->township == 'Kunlong')
								            		ကြမ္းလံု
								            	@endif

								            	@if($post->township == 'Kutkai')
								            		ကြတ္ခိုင္
								            	@endif

								            	@if($post->township == 'Laukkaing')
								            		ေလာက္ကိုင္
								            	@endif

								            	@if($post->township == 'Mabein')
								            		မဘိန္း
								            	@endif

								            	@if($post->township == 'Mongmao')
								            		မိုင္းေမာ
								            	@endif

								            	@if($post->township == 'Mongmit')
								            		မိုးမိတ္
								            	@endif

								            	@if($post->township == 'Mongyai')
								            		မိုင္းရယ္
								            	@endif

								            	@if($post->township == 'Namhsan')
								            		နမ့္ဆန္
								            	@endif

								            	@if($post->township == 'Namtu')
								            		နမၼတူ
								            	@endif

								            	@if($post->township == 'Nanhkan')
								            		နမ့္ခမ္း
								            	@endif

								            	@if($post->township == 'Pangsang')
								            		ပန္ဆန္း
								            	@endif

								            	@if($post->township == 'Pangwaun')
								            		ပန္ဝိုင္
								            	@endif

								            	@if($post->township == 'Tangyan')
								            		တန္႔ယန္း
								            	@endif

								            	@if($post->township == 'Hsihseng')
								            		ဆီဆိုင္
								            	@endif

								            	@if($post->township == 'Kunhing')
								            		ကြန္ဟိန္း
								            	@endif

								            	@if($post->township == 'Kyethi')
								            		ေက်းသီး
								            	@endif

								            	@if($post->township == 'Laihka')
								            		လဲခ်ား
								            	@endif

								            	@if($post->township == 'Langkho')
								            		လင္းေခး
								            	@endif

								            	@if($post->township == 'Lawksawk')
								            		ရပ္ေစာက္
								            	@endif

								            	@if($post->township == 'Mawkmai')
								            		ေမာက္မယ္
								            	@endif

								            	@if($post->township == 'Monghsu')
								            		မိုင္း႐ႈး
								            	@endif

								            	@if($post->township == 'Mongkaung')
								            		မိုင္းေကာင္း
								            	@endif

								            	@if($post->township == 'Mongnai')
								            		မိုးနဲ
								            	@endif

								            	@if($post->township == 'Mongpan')
								            		မိုင္းပန္
								            	@endif

								            	@if($post->township == 'Nansang')
								            		နမ့္စန္
								            	@endif

								            	@if($post->township == 'Pekon')
								            		ဖယ္ခံု
								            	@endif

								            	@if($post->township == 'Ywangan')
								            		ရြာငံ
								            	@endif


								            	<!-- Kayin's Townships -->
								            	<!-- Kayin State (7) -->

								            	@if($post->township == 'HpaAn')
								            		ဘားအံ
								            	@endif

								            	@if($post->township == 'Kawkareik')
								            		ေကာ့ကရိတ္
								            	@endif

								            	@if($post->township == 'Myawaddy')
								            		ျမဝတီ
								            	@endif

								            	@if($post->township == 'Thandaung')
								            		သံေတာင္
								            	@endif

								            	@if($post->township == 'Hlaingbwe')
								            		လိႈင္းဘြဲ ႔
								            	@endif

								            	@if($post->township == 'Hpapun')
								            		ဖာပြန္
								            	@endif

								            	@if($post->township == 'KyainSeikgyi')
								            		ၾကာအင္းဆိပ္ႀကီး
								            	@endif


								            	<!-- Mon's Townships -->
								            	<!-- Mon State (10) -->

								            	@if($post->township == 'Kyaikto')
								            		က်ိဳက္ထို
								            	@endif

								            	@if($post->township == 'Mawlamyine')
								            		ေမာ္လၿမိဳင္
								            	@endif

								            	@if($post->township == 'Thaton')
								            		သထံု
								            	@endif

								            	@if($post->township == 'Bilin')
								            		ဘီးလင္း
								            	@endif

								            	@if($post->township == 'Chaungzon')
								            		ေခ်ာင္းဆံု
								            	@endif

								            	@if($post->township == 'Kyaikmaraw')
								            		က်ိဳက္မေရာ
								            	@endif

								            	@if($post->township == 'Mudon')
								            		မုဒံု
								            	@endif

								            	@if($post->township == 'Paung')
								            		ေပါင္
								            	@endif

								            	@if($post->township == 'Thanbyuzayat')
								            		သံျဖဴဇရပ္
								            	@endif

								            	@if($post->township == 'Ye')
								            		ေရး
								            	@endif


								            	<!-- Rakhine's Townships -->
								            	<!-- Rakhine State (17) -->

								            	@if($post->township == 'Sittwe')
								            		စစ္ေတြ
								            	@endif

								            	@if($post->township == 'Thandwe')
								            		သံတြဲ
								            	@endif

								            	@if($post->township == 'Toungup')
								            		ေတာင္ကုတ္
								            	@endif

								            	@if($post->township == 'Ann')
								            		အမ္း
								            	@endif

								            	@if($post->township == 'Buthidaung')
								            		ဘူးသီးေတာင္
								            	@endif

								            	@if($post->township == 'Gwa')
								            		ဂြ
								            	@endif

								            	@if($post->township == 'Kyaukpyu')
								            		ေက်ာက္ျဖဴ
								            	@endif

								            	@if($post->township == 'Kyauktaw')
								            		ေက်ာက္ေတာ္
								            	@endif

								            	@if($post->township == 'Maungdaw')
								            		ေမာင္ေတာ
								            	@endif

								            	@if($post->township == 'Minbya')
								            		မင္းျပား
								            	@endif

								            	@if($post->township == 'MraukU')
								            		ေျမာက္ဦး
								            	@endif

								            	@if($post->township == 'Munaung')
								            		မာန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myebon')
								            		ေျမပံု
								            	@endif

								            	@if($post->township == 'Pauktaw')
								            		ေပါက္ေတာ
								            	@endif

								            	@if($post->township == 'Ponnagyun')
								            		ပုဏၰားကၽြန္း
								            	@endif

								            	@if($post->township == 'Ramree')
								            		ရမ္းၿဗဲ
								            	@endif

								            	@if($post->township == 'Rathedaung')
								            		ရေသ့ေတာင္
								            	@endif


								            	<!-- Chin's Townships -->
								            	<!-- Chin State (9) -->

								            	@if($post->township == 'Hakha')
								            		ဟားခါး
								            	@endif

								            	@if($post->township == 'Mindat')
								            		မင္းတပ္
								            	@endif

								            	@if($post->township == 'Falam')
								            		ဖလန္း
								            	@endif

								            	@if($post->township == 'Htantlang')
								            		ထန္တလန္
								            	@endif

								            	@if($post->township == 'Kanpetlet')
								            		ကန္ပက္လက္
								            	@endif

								            	@if($post->township == 'Madupi')
								            		မတူပီ
								            	@endif

								            	@if($post->township == 'Paletwa')
								            		ပလက္ဝ
								            	@endif

								            	@if($post->township == 'Tiddim')
								            		တီးတိန္
								            	@endif

								            	@if($post->township == 'Tonzang')
								            		တြမ္းဇံ
								            	@endif


								            	<!-- Kachin's Townships -->
								            	<!-- Kachin State (17) -->

								            	@if($post->township == 'Myitkyina')
								            		ျမစ္ႀကီးနား
								            	@endif

								            	@if($post->township == 'PutaO')
								            		ပူတာအို
								            	@endif

								            	@if($post->township == 'Bhamo')
								            		ဗန္းေမာ္
								            	@endif

								            	@if($post->township == 'Hpakan')
								            		ဖားကန္႔
								            	@endif

								            	@if($post->township == 'Mogaung')
								            		မိုးေကာင္း
								            	@endif

								            	@if($post->township == 'Mohnyin')
								            		မိုးၫွင္း
								            	@endif

								            	@if($post->township == 'Momauk')
								            		မိုးေမာက္
								            	@endif

								            	@if($post->township == 'Shwegu')
								            		ေရႊကူ
								            	@endif

								            	@if($post->township == 'Injangyang')
								            		အင္ဂ်န္းယန္
								            	@endif

								            	@if($post->township == 'Kawnglanghpu')
								            		ေခါင္လံဖူး
								            	@endif

								            	@if($post->township == 'Machanbaw')
								            		မခ်မ္းေဘာ
								            	@endif

								            	@if($post->township == 'Mansi')
								            		မံစီ
								            	@endif

								            	@if($post->township == 'Nogmung')
								            		ေနာင္မြန္း
								            	@endif

								            	@if($post->township == 'Sumprabum')
								            		ဆြမ္ပရာဘြမ္
								            	@endif

								            	@if($post->township == 'Tanai')
								            		တႏိုင္း
								            	@endif

								            	@if($post->township == 'Tsawlaw')
								            		ေဆာ့ေလာ္
								            	@endif

								            	@if($post->township == 'Waingmaw')
								            		ဝိုင္းေမာ္
								            	@endif


								            	<!-- Kayah's Townships -->
								            	<!-- Kayah State (7) -->

								            	@if($post->township == 'Loikaw')
								            		လိြဳင္ေကာ္
								            	@endif

								            	@if($post->township == 'Bawlakhe')
								            		ေဘာလခဲ
								            	@endif

								            	@if($post->township == 'Demoso')
								            		ဒီေမာဆို
								            	@endif

								            	@if($post->township == 'Hpasawng')
								            		ဖားေဆာင္း
								            	@endif

								            	@if($post->township == 'Hpruso')
								            		ဖ႐ႈးဆိုး
								            	@endif

								            	@if($post->township == 'Mese')
								            		မယ္ဆဲ့
								            	@endif

								            	@if($post->township == 'Shadaw')
								            		ရွားေတာ
								            	@endif


								            	&nbsp;,&nbsp;&nbsp;


								            	@if($post->region == 'Yangon')
								            		ရန္ကုန္တိုင္း
								            	@endif

								            	@if($post->region == 'Mandalay')
								            		မႏၱေလးတိုင္း
								            	@endif

								            	@if($post->region == 'Bago')
								            		ပဲခူးတိုင္း
								            	@endif

								            	@if($post->region == 'Ayeyarwady')
								            		ဧရာဝတီတိုင္း
								            	@endif

								            	@if($post->region == 'Magway')
								            		မေကြးတိုင္း
								            	@endif

								            	@if($post->region == 'Sagaing')
								            		စစ္ကိုင္းတိုင္း
								            	@endif

								            	@if($post->region == 'Tanintharyi')
								            		တနသၤာရီတိုင္း
								            	@endif

								            	@if($post->region == 'Shan')
								            		ရွမ္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayin')
								            		ကရင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Mon')
								            		မြန္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Rakhine')
								            		ရခိုင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Chin')
								            		ခ်င္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kachin')
								            		ကခ်င္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayah')
								            		ကယားျပည္နယ္
								            	@endif
									            </span>
				                                <p class="mt-3">
				                                	@if($post->type == 'Apartment')
			                                		တိုက္ခန္း
			                                	@endif

			                                	@if($post->type == 'Condo')
			                                		ကြန္ဒို
			                                	@endif

			                                	@if($post->type == 'House')
			                                		လံုးခ်င္းအိမ္
			                                	@endif

			                                	@if($post->type == 'Land')
			                                		ေျမကြက္ ၊ ျခံကြက္
			                                	@endif

			                                	@if($post->type == 'Office')
			                                		ရုံးခန္း
			                                	@endif

			                                	@if($post->type == 'Shop')
			                                		ဆိုင္ခန္း
			                                	@endif

			                                	@if($post->type == 'Industry')
			                                		စက္မှုဇုန္ ၊ ဂိုေဒါင္
			                                	@endif

			                                	@if($post->type == 'Others')
			                                		အျခား
			                                	@endif
				                                </p>
				                                <p class="mt-2">က်ပ္&nbsp;&nbsp;{{$post->price}}&nbsp;သိန္း</p>
				                                <span>{{$post->bedroom}}&nbsp;<i class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i class="fas fa-bath"></i></span>
				                                <span class="float-right"><i class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
				                                @if($post->specialPost == "Yes")
				                                    <span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">အထူးေျကာ္ျငာ</span>
				                                @endif
								            </div>
								        </div>
							        </div>
							    </div>
							</div>
						</a>
		    		</div>
		    	@endforeach
		    	@foreach(session('normal2') as $post)
		            <div class="col-md-10">
						<a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-10" id="myCard">
							    <div class="card mt-5">
							        @if(unserialize($post->imgs) == null)
							            <div class="row">
							               	<div class="col-md-6">
							                	<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/imgs/noImg.png')}}"></img></div>
							                </div>
							       	@endif
							        @if(unserialize($post->imgs) != null)
							            <div class="row">
							            	<div class="col-md-6">
							            		<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
							            	</div>
							        @endif
								        <div class="col-md-6">
								           	<div class="card-body">
									            <b><span class="card-title" style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
                                                <br><br>

                                                <span>

									            <!-- Yangon's Townships -->
								            	<!-- Yangon Region (44) -->


								            	@if($post->township == 'Lanmadaw')
								            		လမ္းမေတာ္
								            	@endif

								            	@if($post->township == 'Latha')
								            		လသာ
								            	@endif

								            	@if($post->township == 'Kyauktada')
								            		ေက်ာက္တံတား
								            	@endif

								            	@if($post->township == 'Pabedan')
								            		ပန္းပဲတန္း
								            	@endif

								            	@if($post->township == 'Pazundaung')
								            		ပုဇြန္ေတာင္
								            	@endif

								            	@if($post->township == 'Ahlone')
								            		အလံု
								            	@endif

								            	@if($post->township == 'Kyeemyindaing')
								            		ၾကည့္ျမင္တိုင္
								            	@endif

								            	@if($post->township == 'Sanchaung')
								            		စမ္းေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Bahan')
								            		ဗဟန္း
								            	@endif

								            	@if($post->township == 'Botahtaung')
								            		ဗိုလ္တေထာင္
								            	@endif

								            	@if($post->township == 'Mingalartaungnyunt')
								            		မဂၤလာေတာင္ၫြန္႔
								            	@endif

								            	@if($post->township == 'Tamwe')
								            		တာေမြ
								            	@endif

								            	@if($post->township == 'Yankin')
								            		ရန္ကင္း
								            	@endif

								            	@if($post->township == 'Dagon')
								            		ဒဂံု
								            	@endif

								            	@if($post->township == 'DagonEast')
								            		ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonNorth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSouth')
								            		ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း
								            	@endif

								            	@if($post->township == 'DagonSeik')
								            		ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း
								            	@endif

								            	@if($post->township == 'Kamaryut')
								            		ကမာရြတ္
								            	@endif

								            	@if($post->township == 'Insein')
								            		အင္းစိန္
								            	@endif

								            	@if($post->township == 'Hlaing')
								            		လိႈင္
								            	@endif

								            	@if($post->township == 'Hlaingtharyar')
								            		လိႈင္သာယာ
								            	@endif

								            	@if($post->township == 'Mayangon')
								            		မရမ္းကုန္း
								            	@endif

								            	@if($post->township == 'Mingaladon')
								            		မဂၤလာဒံု
								            	@endif

								            	@if($post->township == 'NorthOkkalapa')
								            		ေျမာက္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'SouthOkkalapa')
								            		ေတာင္ဥကၠလာပ
								            	@endif

								            	@if($post->township == 'Thingangyun')
								            		သဃၤန္းကၽြန္း
								            	@endif

								            	@if($post->township == 'Thaketa')
								            		သာေကတ
								            	@endif

								            	@if($post->township == 'Thanlyin')
								            		သံလ်င္
								            	@endif

								            	@if($post->township == 'Dala')
								            		ဒလ
								            	@endif

								            	@if($post->township == 'Dawbon')
								            		ေဒါပံု
								            	@endif

								            	@if($post->township == 'Hmawbi')
								            		ေမွာ္ဘီ
								            	@endif

								            	@if($post->township == 'Hlegu')
								            		လွည္းကူး
								            	@endif

								            	@if($post->township == 'Htantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Kawhmu')
								            		ေကာ့မႉး
								            	@endif

								            	@if($post->township == 'Kayan')
								            		ခရမ္း
								            	@endif

								            	@if($post->township == 'Kungyangon')
								            		ကြမ္းၿခံကုန္း
								            	@endif

								            	@if($post->township == 'Shwepyithar')
								            		ေရႊျပည္သာ
								            	@endif

								            	@if($post->township == 'Taikkyi')
								            		တိုက္ႀကီး
								            	@endif

								            	@if($post->township == 'Thongwa')
								            		သံုးခြ
								            	@endif

								            	@if($post->township == 'Twantay')
								            		တြံ ႔ေတး
								            	@endif

								            	@if($post->township == 'Kyauktan')
								            		ေက်ာက္တန္း
								            	@endif

								            	@if($post->township == 'Seikgyikanaungto')
								            		ဆိပ္ႀကီးခေနာင္တို
								            	@endif

								            	@if($post->township == 'PalaeMyothit')
								            		ပုလဲၿမိဳ ႔သစ္
								            	@endif


								            	<!-- Mandalay's Townships -->
								            	<!-- Mandalay Region (36) -->


								            	@if($post->township == 'AungMyayTharZan')
								            		ေအာင္ေျမသာဇံ
								            	@endif

								            	@if($post->township == 'ChanAyeTharZan')
								            		ခ်မ္းေအးသာဇံ
								            	@endif

								            	@if($post->township == 'MaharAungMyay')
								            		မဟာေအာင္ေျမ
								            	@endif

								            	@if($post->township == 'ChanMyaTharSi')
								            		ခ်မ္းျမသာစည္
								            	@endif

								            	@if($post->township == 'PyiGyiTanKon')
								            		ျပည္ႀကီးတံခြန္
								            	@endif

								            	@if($post->township == 'Amarapura')
								            		အမရပူရ
								            	@endif

								            	@if($post->township == 'PaTheinGyi')
								            		ပုသိမ္ႀကီး
								            	@endif

								            	@if($post->township == 'NayPyiTaw')
								            		ေနျပည္ေတာ္
								            	@endif

								            	@if($post->township == 'Pyinmana')
								            		ပ်ဥ္းမနား
								            	@endif

								            	@if($post->township == 'Tatkon')
								            		တပ္ကုန္း
								            	@endif

								            	@if($post->township == 'Lewe')
								            		လယ္ေဝး
								            	@endif

								            	@if($post->township == 'Dekkhinathiri')
								            		ဒကၡိဏသီရိ
								            	@endif

								            	@if($post->township == 'Ottarathiri')
								            		ဥတၱရသီရိ
								            	@endif

								            	@if($post->township == 'Pobbathiri')
								            		ပုပၺသီရိ
								            	@endif

								            	@if($post->township == 'Zabuthiri')
								            		ဇမၼူသီရိ
								            	@endif

								            	@if($post->township == 'Zeyathiri')
								            		ေဇယ်ာသီရိ
								            	@endif

								            	@if($post->township == 'PyinOoLwin')
								            		ျပင္ဦးလြင္
								            	@endif

								            	@if($post->township == 'Madaya')
								            		မတၱရာ
								            	@endif

								            	@if($post->township == 'Singu')
								            		စဥ့္ကူး
								            	@endif

								            	@if($post->township == 'Thabeikkyin')
								            		သပိတ္က်င္း
								            	@endif

								            	@if($post->township == 'Mogok')
								            		မိုးကုတ္
								            	@endif

								            	@if($post->township == 'Kyaukpadaung')
								            		ေက်ာက္ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Kyaukse')
								            		ေက်ာက္ဆည္
								            	@endif

								            	@if($post->township == 'Sintgaing')
								            		စဥ့္ကိုင္
								            	@endif

								            	@if($post->township == 'Myittha')
								            		ျမစ္သား
								            	@endif

								            	@if($post->township == 'TadaU')
								            		တံတားဦး
								            	@endif

								            	@if($post->township == 'Myingyan')
								            		ျမင္းၿခံ
								            	@endif

								            	@if($post->township == 'Thaungtha')
								            		ေတာင္သာ
								            	@endif

								            	@if($post->township == 'Natogyi')
								            		ႏြားထိုးႀကီး
								            	@endif

								            	@if($post->township == 'Nyaung-U')
								            		ေညာင္ဦး
								            	@endif

								            	@if($post->township == 'Meiktila')
								            		မိတၳီလာ
								            	@endif

								            	@if($post->township == 'Mahlaing')
								            		မလႈိင္
								            	@endif

								            	@if($post->township == 'Thazi')
								            		သာစည္
								            	@endif

								            	@if($post->township == 'Wundwin')
								            		ဝမ္းတြင္း
								            	@endif

								            	@if($post->township == 'Pyawbwe')
								            		ေပ်ာ္ဘြယ္
								            	@endif

								            	@if($post->township == 'Yamethin')
								            		ရမည္းသင္း
								            	@endif


								            	<!-- Bago's Townships -->
								            	<!-- Bago Region (29) -->


								            	@if($post->township == 'Bago')
								            		ပဲခူး
								            	@endif

								            	@if($post->township == 'DaikU')
								            		ဒိုက္ဦး
								            	@endif

								            	@if($post->township == 'Kawa')
								            		ကဝ
								            	@endif

								            	@if($post->township == 'Thanatpin')
								            		သနပ္ပင္
								            	@endif

								            	@if($post->township == 'Waw')
								            		ေဝါ
								            	@endif

								            	@if($post->township == 'Nyaunglebin')
								            		ေညာင္ေလးပင္
								            	@endif

								            	@if($post->township == 'Shwegyin')
								            		ေရႊက်င္
								            	@endif

								            	@if($post->township == 'Pyay')
								            		ျပည္
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Paukkaung')
								            		ေပါက္ေခါင္း
								            	@endif

								            	@if($post->township == 'Thegon')
								            		သဲကုန္း
								            	@endif

								            	@if($post->township == 'Shwedaung')
								            		ေရႊေတာင္
								            	@endif

								            	@if($post->township == 'Padaung')
								            		ပန္းေတာင္း
								            	@endif

								            	@if($post->township == 'Paungde')
								            		ေပါင္းတည္
								            	@endif

								            	@if($post->township == 'Nattalin')
								            		နတ္တလင္း
								            	@endif

								            	@if($post->township == 'Zigon')
								            		ဇီးကုန္း
								            	@endif

								            	@if($post->township == 'Tharrawaddy')
								            		သာယာဝတီ
								            	@endif

								            	@if($post->township == 'Gyobingauk')
								            		ႀကိဳ ႔ပင္ေကာက္
								            	@endif

								            	@if($post->township == 'Letpadan')
								            		လက္ပံတန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Monyo')
								            		မိုးညိဳ
								            	@endif

								            	@if($post->township == 'Okpho')
								            		အုတ္ဖို
								            	@endif

								            	@if($post->township == 'Taungoo')
								            		ေတာင္ငူ
								            	@endif

								            	@if($post->township == 'Oktwin')
								            		အုတ္တြင္း
								            	@endif

								            	@if($post->township == 'Tantabin')
								            		ထန္းတပင္
								            	@endif

								            	@if($post->township == 'Yedashe')
								            		ေရတာရွည္
								            	@endif

								            	@if($post->township == 'Pyu')
								            		ျဖဴ း
								            	@endif

								            	@if($post->township == 'Kyauktaga')
								            		ေက်ာက္တံခါး
								            	@endif

								            	@if($post->township == 'Kyaukkyi')
								            		ေက်ာက္ႀကီး
								            	@endif

								            	@if($post->township == 'HpaYarGyi')
								            		ဘုရားႀကီး
								            	@endif


								            	<!-- Ayeyarwady's Townships -->
								            	<!-- Ayeyarwady Region (25) -->


								            	@if($post->township == 'Bogale')
								            		ဘိုကေလး
								            	@endif

								            	@if($post->township == 'Danubyu')
								            		ဓႏုျဖဴ
								            	@endif

								            	@if($post->township == 'Einme')
								            		အိမ္မဲ
								            	@endif

								            	@if($post->township == 'Hinthada')
								            		ဟသၤာတ
								            	@endif

								            	@if($post->township == 'Ingapu')
								            		အဂၤပူ
								            	@endif

								            	@if($post->township == 'Kangyidaunt')
								            		ကန္ႀကီးေထာင့္
								            	@endif

								            	@if($post->township == 'Kyaiklat')
								            		က်ိဳက္လတ္
								            	@endif

								            	@if($post->township == 'Kyangin')
								            		ႀကံခင္း
								            	@endif

								            	@if($post->township == 'Kyaunggon')
								            		ေက်ာင္းကုန္း
								            	@endif

								            	@if($post->township == 'Kyonpyaw')
								            		က်ံဳေပ်ာ္
								            	@endif

								            	@if($post->township == 'Labutta')
								            		လပြတၱာ
								            	@endif

								            	@if($post->township == 'Lemyethna')
								            		ေလးမ်က္ႏွာ
								            	@endif

								            	@if($post->township == 'Maubin')
								            		မအူပင္
								            	@endif

								            	@if($post->township == 'Mawlamyinegyun')
								            		ေမာ္လၿမိဳင္ကၽြန္း
								            	@endif

								            	@if($post->township == 'Myanaung')
								            		ျမန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myaungmya')
								            		ေျမာင္းျမ
								            	@endif

								            	@if($post->township == 'Ngapudaw')
								            		ငပုေတာ
								            	@endif

								            	@if($post->township == 'Nyaungdon')
								            		ေညာင္တုန္း
								            	@endif

								            	@if($post->township == 'Pantanaw')
								            		ပန္းတေနာ္
								            	@endif

								            	@if($post->township == 'Pathein')
								            		ပုသိမ္
								            	@endif

								            	@if($post->township == 'Pyapon')
								            		ဖ်ာပံု
								            	@endif

								            	@if($post->township == 'Thabaung')
								            		သာေပါင္း
								            	@endif

								            	@if($post->township == 'Wakema')
								            		ဝါးခယ္မ
								            	@endif

								            	@if($post->township == 'Yegyi')
								            		ေရၾကည္
								            	@endif

								            	@if($post->township == 'Zalun')
								            		ဇလြန္
								            	@endif


								            	<!-- Magway's Townships -->
								            	<!-- Magway Region (25) -->


								            	@if($post->township == 'Aunglan')
								            		ေအာင္လံ
								            	@endif

								            	@if($post->township == 'Chauk')
								            		ေခ်ာက္
								            	@endif

								            	@if($post->township == 'Gangaw')
								            		ဂန္႔ေဂါ
								            	@endif

								            	@if($post->township == 'Kamma')
								            		ကံမ
								            	@endif

								            	@if($post->township == 'Magway')
								            		မေကြး
								            	@endif

								            	@if($post->township == 'Minbu')
								            		မင္းဘူး
								            	@endif

								            	@if($post->township == 'Mindon')
								            		မင္းတုန္း
								            	@endif

								            	@if($post->township == 'Minhla')
								            		မင္းလွ
								            	@endif

								            	@if($post->township == 'Myaing')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myothit')
								            		ၿမိဳ ႔သစ္
								            	@endif

								            	@if($post->township == 'Natmauk')
								            		နတ္ေမာက္
								            	@endif

								            	@if($post->township == 'Ngape')
								            		ငဖဲ
								            	@endif

								            	@if($post->township == 'Pakokku')
								            		ပခုကၠဴ
								            	@endif

								            	@if($post->township == 'Pauk')
								            		ေပါက္
								            	@endif

								            	@if($post->township == 'Pwintbyu')
								            		ပြင့္ျဖဴ
								            	@endif

								            	@if($post->township == 'Salin')
								            		စလင္း
								            	@endif

								            	@if($post->township == 'Saw')
								            		ေဆာ
								            	@endif

								            	@if($post->township == 'Seikphyu')
								            		ဆိပ္ျဖဴ
								            	@endif

								            	@if($post->township == 'Sidoktaya')
								            		ေစတုတၱရာ
								            	@endif

								            	@if($post->township == 'Sinbaungwe')
								            		ဆင္ေပါင္ဝဲ
								            	@endif

								            	@if($post->township == 'Taungdwingyi')
								            		ေတာင္တြင္းႀကီး
								            	@endif

								            	@if($post->township == 'Thayet')
								            		သရပ္
								            	@endif

								            	@if($post->township == 'Tilin')
								            		ထီးလင္း
								            	@endif

								            	@if($post->township == 'Yenangyaung')
								            		ေရနံေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yesagyo')
								            		ေရစႀကိဳ
								            	@endif


								            	<!-- Sagaing's Townships -->
								            	<!-- Sagaing Region (36) -->

								            	@if($post->township == 'Sagaing')
								            		စစ္ကိုင္း
								            	@endif

								            	@if($post->township == 'Monywa')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Shwebo')
								            		မံုရြာ
								            	@endif

								            	@if($post->township == 'Tabayin')
								            		ဒီပဲယင္း
								            	@endif

								            	@if($post->township == 'Katha')
								            		ကသာ
								            	@endif

								            	@if($post->township == 'Ayadaw')
								            		အရာေတာ္
								            	@endif

								            	@if($post->township == 'Banmauk')
								            		ဗန္းေမာက္
								            	@endif

								            	@if($post->township == 'Budalin')
								            		မုတလင္
								            	@endif

								            	@if($post->township == 'ChaungU')
								            		ေခ်ာင္ဦး
								            	@endif

								            	@if($post->township == 'Hkamti')
								            		ခႏၱီး
								            	@endif

								            	@if($post->township == 'Homalin')
								            		ဟုမၼလင္း
								            	@endif

								            	@if($post->township == 'Indaw')
								            		အင္းေတာ္
								            	@endif

								            	@if($post->township == 'Kale')
								            		ကေလး
								            	@endif

								            	@if($post->township == 'Kalewa')
								            		ကေလးဝ
								            	@endif

								            	@if($post->township == 'kanbalu')
								            		ကန္႔ဘလူ
								            	@endif

								            	@if($post->township == 'Kani')
								            		ကနီး
								            	@endif

								            	@if($post->township == 'Kawlin')
								            		ေကာလင္း
								            	@endif

								            	@if($post->township == 'KhinU')
								            		ခင္ဦး
								            	@endif

								            	@if($post->township == 'Kyunhla')
								            		ကၽြန္းလွ
								            	@endif

								            	@if($post->township == 'Lahe')
								            		လဟယ္
								            	@endif

								            	@if($post->township == 'Mawlaik')
								            		ေမာ္လိုက္
								            	@endif

								            	@if($post->township == 'Mingin')
								            		မင္းကင္း
								            	@endif

								            	@if($post->township == 'Myaung')
								            		ၿမိဳင္
								            	@endif

								            	@if($post->township == 'Myinmu')
								            		ျမင္းမူ
								            	@endif

								            	@if($post->township == 'Nanyun')
								            		နန္းယြန္း
								            	@endif

								            	@if($post->township == 'Pale')
								            		ပုလဲ
								            	@endif

								            	@if($post->township == 'Paungbyin')
								            		ေဖာင္းျပင္
								            	@endif

								            	@if($post->township == 'Pinlebu')
								            		ပင္လယ္ဘူး
								            	@endif

								            	@if($post->township == 'Salingyi')
								            		ဆားလင္းႀကီး
								            	@endif

								            	@if($post->township == 'Tamu')
								            		တမူး
								            	@endif

								            	@if($post->township == 'Taze')
								            		တန္႔ဆည္
								            	@endif

								            	@if($post->township == 'Tigyaing')
								            		ထီးခ်ိဳင့္
								            	@endif

								            	@if($post->township == 'Wetlet')
								            		ဝက္လက္
								            	@endif

								            	@if($post->township == 'Wuntho')
								            		ဝန္းသို
								            	@endif

								            	@if($post->township == 'YeU')
								            		ေရဦး
								            	@endif

								            	@if($post->township == 'Yinmabin')
								            		ယင္းမာပင္
								            	@endif


								            	<!-- Tanintharyi's Townships -->
								            	<!-- Tanintharyi Region (9) -->

								            	@if($post->township == 'Dawei')
								            		ထားဝယ္
								            	@endif

								            	@if($post->township == 'Kawthoung')
								            		ေကာ့ေသာင္း
								            	@endif

								            	@if($post->township == 'Myeik')
								            		ၿမိတ္
								            	@endif

								            	@if($post->township == 'Bokpyin')
								            		ဘုတ္ျပင္း
								            	@endif

								            	@if($post->township == 'Kyunsu')
								            		ကၽြန္းစု
								            	@endif

								            	@if($post->township == 'Palaw')
								            		ပူေလာ
								            	@endif

								            	@if($post->township == 'Tanintharyi')
								            		တနသၤာရီ
								            	@endif

								            	@if($post->township == 'Thayetchaung')
								            		သရက္ေခ်ာင္း
								            	@endif

								            	@if($post->township == 'Yebyu')
								            		ေရျဖဴ
								            	@endif


								            	<!-- Shan's Townships -->
								            	<!-- Shan State (53) -->

								            	@if($post->township == 'Taunggyi')
								            		ေတာင္ႀကီး
								            	@endif

								            	@if($post->township == 'Kengtung')
								            		က်ိဳင္းတံု
								            	@endif

								            	@if($post->township == 'Tachileik')
								            		တာခ်ီလိတ္
								            	@endif

								            	@if($post->township == 'Hsipaw')
								            		သီေပါ
								            	@endif

								            	@if($post->township == 'Kyuakme')
								            		ေက်ာက္မဲ
								            	@endif

								            	@if($post->township == 'Lashio')
								            		လား႐ႈိး
								            	@endif

								            	@if($post->township == 'Muse')
								            		မူဆယ္
								            	@endif

								            	@if($post->township == 'Nawnghkio')
								            		ေနာင္ခ်ိဳ
								            	@endif

								            	@if($post->township == 'Hopong')
								            		ဟိုပံုး
								            	@endif

								            	@if($post->township == 'Kalaw')
								            		ကေလာ
								            	@endif

								            	@if($post->township == 'Loilen')
								            		လိြဳင္လင္
								            	@endif

								            	@if($post->township == 'Nyaungshwe')
								            		ေညာင္ေရႊ
								            	@endif

								            	@if($post->township == 'Pindaya')
								            		ပင္းတယ
								            	@endif

								            	@if($post->township == 'Pinlaung')
								            		ပင္ေလာင္း
								            	@endif

								            	@if($post->township == 'Matman')
								            		မက္မန္း
								            	@endif

								            	@if($post->township == 'Monghpyak')
								            		မိုင္းျဖတ္
								            	@endif

								            	@if($post->township == 'Monghsat')
								            		မိုင္းဆတ္
								            	@endif

								            	@if($post->township == 'Mongkhet')
								            		မိုင္းခတ္
								            	@endif

								            	@if($post->township == 'Mongla')
								            		မိုင္းလား
								            	@endif

								            	@if($post->township == 'Mongping')
								            		မိုင္းျပင္း
								            	@endif

								            	@if($post->township == 'Mongton')
								            		မိုင္းတုန္း
								            	@endif

								            	@if($post->township == 'Mongyang')
								            		မိုင္းယန္း
								            	@endif
								            	
								            	@if($post->township == 'Mongyawng')
								            		မိုင္းေယာင္း
								            	@endif

								            	@if($post->township == 'Hopang')
								            		ဟိုပန္
								            	@endif

								            	@if($post->township == 'Hseni')
								            		သိႏၷီ
								            	@endif

								            	@if($post->township == 'Konkyan')
								            		ကုန္းၾကမ္း
								            	@endif

								            	@if($post->township == 'Kunlong')
								            		ကြမ္းလံု
								            	@endif

								            	@if($post->township == 'Kutkai')
								            		ကြတ္ခိုင္
								            	@endif

								            	@if($post->township == 'Laukkaing')
								            		ေလာက္ကိုင္
								            	@endif

								            	@if($post->township == 'Mabein')
								            		မဘိန္း
								            	@endif

								            	@if($post->township == 'Mongmao')
								            		မိုင္းေမာ
								            	@endif

								            	@if($post->township == 'Mongmit')
								            		မိုးမိတ္
								            	@endif

								            	@if($post->township == 'Mongyai')
								            		မိုင္းရယ္
								            	@endif

								            	@if($post->township == 'Namhsan')
								            		နမ့္ဆန္
								            	@endif

								            	@if($post->township == 'Namtu')
								            		နမၼတူ
								            	@endif

								            	@if($post->township == 'Nanhkan')
								            		နမ့္ခမ္း
								            	@endif

								            	@if($post->township == 'Pangsang')
								            		ပန္ဆန္း
								            	@endif

								            	@if($post->township == 'Pangwaun')
								            		ပန္ဝိုင္
								            	@endif

								            	@if($post->township == 'Tangyan')
								            		တန္႔ယန္း
								            	@endif

								            	@if($post->township == 'Hsihseng')
								            		ဆီဆိုင္
								            	@endif

								            	@if($post->township == 'Kunhing')
								            		ကြန္ဟိန္း
								            	@endif

								            	@if($post->township == 'Kyethi')
								            		ေက်းသီး
								            	@endif

								            	@if($post->township == 'Laihka')
								            		လဲခ်ား
								            	@endif

								            	@if($post->township == 'Langkho')
								            		လင္းေခး
								            	@endif

								            	@if($post->township == 'Lawksawk')
								            		ရပ္ေစာက္
								            	@endif

								            	@if($post->township == 'Mawkmai')
								            		ေမာက္မယ္
								            	@endif

								            	@if($post->township == 'Monghsu')
								            		မိုင္း႐ႈး
								            	@endif

								            	@if($post->township == 'Mongkaung')
								            		မိုင္းေကာင္း
								            	@endif

								            	@if($post->township == 'Mongnai')
								            		မိုးနဲ
								            	@endif

								            	@if($post->township == 'Mongpan')
								            		မိုင္းပန္
								            	@endif

								            	@if($post->township == 'Nansang')
								            		နမ့္စန္
								            	@endif

								            	@if($post->township == 'Pekon')
								            		ဖယ္ခံု
								            	@endif

								            	@if($post->township == 'Ywangan')
								            		ရြာငံ
								            	@endif


								            	<!-- Kayin's Townships -->
								            	<!-- Kayin State (7) -->

								            	@if($post->township == 'HpaAn')
								            		ဘားအံ
								            	@endif

								            	@if($post->township == 'Kawkareik')
								            		ေကာ့ကရိတ္
								            	@endif

								            	@if($post->township == 'Myawaddy')
								            		ျမဝတီ
								            	@endif

								            	@if($post->township == 'Thandaung')
								            		သံေတာင္
								            	@endif

								            	@if($post->township == 'Hlaingbwe')
								            		လိႈင္းဘြဲ ႔
								            	@endif

								            	@if($post->township == 'Hpapun')
								            		ဖာပြန္
								            	@endif

								            	@if($post->township == 'KyainSeikgyi')
								            		ၾကာအင္းဆိပ္ႀကီး
								            	@endif


								            	<!-- Mon's Townships -->
								            	<!-- Mon State (10) -->

								            	@if($post->township == 'Kyaikto')
								            		က်ိဳက္ထို
								            	@endif

								            	@if($post->township == 'Mawlamyine')
								            		ေမာ္လၿမိဳင္
								            	@endif

								            	@if($post->township == 'Thaton')
								            		သထံု
								            	@endif

								            	@if($post->township == 'Bilin')
								            		ဘီးလင္း
								            	@endif

								            	@if($post->township == 'Chaungzon')
								            		ေခ်ာင္းဆံု
								            	@endif

								            	@if($post->township == 'Kyaikmaraw')
								            		က်ိဳက္မေရာ
								            	@endif

								            	@if($post->township == 'Mudon')
								            		မုဒံု
								            	@endif

								            	@if($post->township == 'Paung')
								            		ေပါင္
								            	@endif

								            	@if($post->township == 'Thanbyuzayat')
								            		သံျဖဴဇရပ္
								            	@endif

								            	@if($post->township == 'Ye')
								            		ေရး
								            	@endif


								            	<!-- Rakhine's Townships -->
								            	<!-- Rakhine State (17) -->

								            	@if($post->township == 'Sittwe')
								            		စစ္ေတြ
								            	@endif

								            	@if($post->township == 'Thandwe')
								            		သံတြဲ
								            	@endif

								            	@if($post->township == 'Toungup')
								            		ေတာင္ကုတ္
								            	@endif

								            	@if($post->township == 'Ann')
								            		အမ္း
								            	@endif

								            	@if($post->township == 'Buthidaung')
								            		ဘူးသီးေတာင္
								            	@endif

								            	@if($post->township == 'Gwa')
								            		ဂြ
								            	@endif

								            	@if($post->township == 'Kyaukpyu')
								            		ေက်ာက္ျဖဴ
								            	@endif

								            	@if($post->township == 'Kyauktaw')
								            		ေက်ာက္ေတာ္
								            	@endif

								            	@if($post->township == 'Maungdaw')
								            		ေမာင္ေတာ
								            	@endif

								            	@if($post->township == 'Minbya')
								            		မင္းျပား
								            	@endif

								            	@if($post->township == 'MraukU')
								            		ေျမာက္ဦး
								            	@endif

								            	@if($post->township == 'Munaung')
								            		မာန္ေအာင္
								            	@endif

								            	@if($post->township == 'Myebon')
								            		ေျမပံု
								            	@endif

								            	@if($post->township == 'Pauktaw')
								            		ေပါက္ေတာ
								            	@endif

								            	@if($post->township == 'Ponnagyun')
								            		ပုဏၰားကၽြန္း
								            	@endif

								            	@if($post->township == 'Ramree')
								            		ရမ္းၿဗဲ
								            	@endif

								            	@if($post->township == 'Rathedaung')
								            		ရေသ့ေတာင္
								            	@endif


								            	<!-- Chin's Townships -->
								            	<!-- Chin State (9) -->

								            	@if($post->township == 'Hakha')
								            		ဟားခါး
								            	@endif

								            	@if($post->township == 'Mindat')
								            		မင္းတပ္
								            	@endif

								            	@if($post->township == 'Falam')
								            		ဖလန္း
								            	@endif

								            	@if($post->township == 'Htantlang')
								            		ထန္တလန္
								            	@endif

								            	@if($post->township == 'Kanpetlet')
								            		ကန္ပက္လက္
								            	@endif

								            	@if($post->township == 'Madupi')
								            		မတူပီ
								            	@endif

								            	@if($post->township == 'Paletwa')
								            		ပလက္ဝ
								            	@endif

								            	@if($post->township == 'Tiddim')
								            		တီးတိန္
								            	@endif

								            	@if($post->township == 'Tonzang')
								            		တြမ္းဇံ
								            	@endif


								            	<!-- Kachin's Townships -->
								            	<!-- Kachin State (17) -->

								            	@if($post->township == 'Myitkyina')
								            		ျမစ္ႀကီးနား
								            	@endif

								            	@if($post->township == 'PutaO')
								            		ပူတာအို
								            	@endif

								            	@if($post->township == 'Bhamo')
								            		ဗန္းေမာ္
								            	@endif

								            	@if($post->township == 'Hpakan')
								            		ဖားကန္႔
								            	@endif

								            	@if($post->township == 'Mogaung')
								            		မိုးေကာင္း
								            	@endif

								            	@if($post->township == 'Mohnyin')
								            		မိုးၫွင္း
								            	@endif

								            	@if($post->township == 'Momauk')
								            		မိုးေမာက္
								            	@endif

								            	@if($post->township == 'Shwegu')
								            		ေရႊကူ
								            	@endif

								            	@if($post->township == 'Injangyang')
								            		အင္ဂ်န္းယန္
								            	@endif

								            	@if($post->township == 'Kawnglanghpu')
								            		ေခါင္လံဖူး
								            	@endif

								            	@if($post->township == 'Machanbaw')
								            		မခ်မ္းေဘာ
								            	@endif

								            	@if($post->township == 'Mansi')
								            		မံစီ
								            	@endif

								            	@if($post->township == 'Nogmung')
								            		ေနာင္မြန္း
								            	@endif

								            	@if($post->township == 'Sumprabum')
								            		ဆြမ္ပရာဘြမ္
								            	@endif

								            	@if($post->township == 'Tanai')
								            		တႏိုင္း
								            	@endif

								            	@if($post->township == 'Tsawlaw')
								            		ေဆာ့ေလာ္
								            	@endif

								            	@if($post->township == 'Waingmaw')
								            		ဝိုင္းေမာ္
								            	@endif


								            	<!-- Kayah's Townships -->
								            	<!-- Kayah State (7) -->

								            	@if($post->township == 'Loikaw')
								            		လိြဳင္ေကာ္
								            	@endif

								            	@if($post->township == 'Bawlakhe')
								            		ေဘာလခဲ
								            	@endif

								            	@if($post->township == 'Demoso')
								            		ဒီေမာဆို
								            	@endif

								            	@if($post->township == 'Hpasawng')
								            		ဖားေဆာင္း
								            	@endif

								            	@if($post->township == 'Hpruso')
								            		ဖ႐ႈးဆိုး
								            	@endif

								            	@if($post->township == 'Mese')
								            		မယ္ဆဲ့
								            	@endif

								            	@if($post->township == 'Shadaw')
								            		ရွားေတာ
								            	@endif


								            	&nbsp;,&nbsp;&nbsp;


								            	@if($post->region == 'Yangon')
								            		ရန္ကုန္တိုင္း
								            	@endif

								            	@if($post->region == 'Mandalay')
								            		မႏၱေလးတိုင္း
								            	@endif

								            	@if($post->region == 'Bago')
								            		ပဲခူးတိုင္း
								            	@endif

								            	@if($post->region == 'Ayeyarwady')
								            		ဧရာဝတီတိုင္း
								            	@endif

								            	@if($post->region == 'Magway')
								            		မေကြးတိုင္း
								            	@endif

								            	@if($post->region == 'Sagaing')
								            		စစ္ကိုင္းတိုင္း
								            	@endif

								            	@if($post->region == 'Tanintharyi')
								            		တနသၤာရီတိုင္း
								            	@endif

								            	@if($post->region == 'Shan')
								            		ရွမ္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayin')
								            		ကရင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Mon')
								            		မြန္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Rakhine')
								            		ရခိုင္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Chin')
								            		ခ်င္းျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kachin')
								            		ကခ်င္ျပည္နယ္
								            	@endif

								            	@if($post->region == 'Kayah')
								            		ကယားျပည္နယ္
								            	@endif
									            </span>
				                                <p class="mt-3">
				                                	@if($post->type == 'Apartment')
			                                		တိုက္ခန္း
			                                	@endif

			                                	@if($post->type == 'Condo')
			                                		ကြန္ဒို
			                                	@endif

			                                	@if($post->type == 'House')
			                                		လံုးခ်င္းအိမ္
			                                	@endif

			                                	@if($post->type == 'Land')
			                                		ေျမကြက္ ၊ ျခံကြက္
			                                	@endif

			                                	@if($post->type == 'Office')
			                                		ရုံးခန္း
			                                	@endif

			                                	@if($post->type == 'Shop')
			                                		ဆိုင္ခန္း
			                                	@endif

			                                	@if($post->type == 'Industry')
			                                		စက္မှုဇုန္ ၊ ဂိုေဒါင္
			                                	@endif

			                                	@if($post->type == 'Others')
			                                		အျခား
			                                	@endif
				                                </p>
				                                <p class="mt-2">က်ပ္&nbsp;&nbsp;{{$post->price}}&nbsp;သိန္း</p>
				                                <span>{{$post->bedroom}}&nbsp;<i class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i class="fas fa-bath"></i></span>
				                                <span class="float-right"><i class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
				                                @if($post->specialPost == "Yes")
				                                    <span class="text-danger" style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">အထူးေျကာ္ျငာ</span>
				                                @endif
								            </div>
								        </div>
							        </div>
							    </div>
							</div>
						</a>
		    		</div>
		    	@endforeach
		    @endif
        </div>
    </div>
</div>

	<div class="container mt-5">
		{{$specialPost->render()}}
	</div>

@endsection

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $("#region").change(function(){
            var val = $(this).val();
            if(val == "Yangon"){
                $("#township").html('<option value="Lanmadaw">လမ္းမေတာ္</option><option value="Latha">လသာ</option><option value="Kyauktada">ေက်ာက္တံတား</option><option value="Pabedan">ပန္းပဲတန္း</option><option value="Pazundaung">ပုဇြန္ေတာင္</option><option value="Ahlone">အလံု</option><option value="Kyeemyindaing">ၾကည့္ျမင္တိုင္</option><option value="Sanchaung">စမ္းေခ်ာင္း</option><option value="Bahan">ဗဟန္း</option><option value="Botahtaung">ဗိုလ္တေထာင္</option><option value="Mingalartaungnyunt">မဂၤလာေတာင္ၫြန္႔</option><option value="Tamwe">တာေမြ</option><option value="Yankin">ရန္ကင္း</option><option value="Dagon">ဒဂံု</option><option value="DagonEast">ဒဂံုၿမိဳ ႔သစ္ အေရွ ႔ပိုင္း</option><option value="DagonNorth">ဒဂံုၿမိဳ ႔သစ္ ေျမာက္ပိုင္း</option><option value="DagonSouth">ဒဂံုၿမိဳ ႔သစ္ ေတာင္ပိုင္း</option><option value="DagonSeik">ဒဂံုၿမိဳ ႔သစ္ ဆိပ္ကမ္း</option><option value="Kamaryut">ကမာရြတ္</option><option value="Insein">အင္းစိန္</option><option value="Hlaing">လိႈင္</option><option value="Hlaingtharyar">လိႈင္သာယာ</option><option value="Mayangon">မရမ္းကုန္း</option><option value="Mingaladon">မဂၤလာဒံု</option><option value="NorthOkkalapa">ေျမာက္ဥကၠလာပ</option><option value="SouthOkkalapa">ေတာင္ဥကၠလာပ</option><option value="Thingangyun">သဃၤန္းကၽြန္း</option><option value="Thaketa">သာေကတ</option><option value="Thanlyin">သံလ်င္</option><option value="Dala">ဒလ</option><option value="Dawbon">ေဒါပံု</option><option value="Hmawbi">ေမွာ္ဘီ</option><option value="Hlegu">လွည္းကူး</option><option value="Htantabin">ထန္းတပင္</option><option value="Kawhmu">ေကာ့မႉး</option><option value="Kayan">ခရမ္း</option><option value="Kungyangon">ကြမ္းၿခံကုန္း</option><option value="Shwepyithar">ေရႊျပည္သာ</option><option value="Taikkyi">တိုက္ႀကီး</option><option value="Thongwa">သံုးခြ</option><option value="Twantay">တြံ ႔ေတး</option><option value="Kyauktan">ေက်ာက္တန္း</option><option value="Seikgyikanaungto">ဆိပ္ႀကီးခေနာင္တို</option><option value="PalaeMyothit">ပုလဲၿမိဳ ႔သစ္</option>');

            }else if(val == "Mandalay"){
            	$("#township").html('<option value="AungMyayTharZan">ေအာင္ေျမသာဇံ</option><option value="ChanAyeTharZan">ခ်မ္းေအးသာဇံ</option><option value="MaharAungMyay">မဟာေအာင္ေျမ</option><option value="ChanMyaTharSi">ခ်မ္းျမသာစည္</option><option value="PyiGyiTanKon">ျပည္ႀကီးတံခြန္</option><option value="Amarapura">အမရပူရ</option><option value="PaTheinGyi">ပုသိမ္ႀကီး</option><option value="NayPyiTaw">ေနျပည္ေတာ္</option><option value="Pyinmana">ပ်ဥ္းမနား</option><option value="Tatkon">တပ္ကုန္း</option><option value="Lewe">လယ္ေဝး</option><option value="Dekkhinathiri">ဒကၡိဏသီရိ</option><option value="Ottarathiri">ဥတၱရသီရိ</option><option value="Pobbathiri">ပုပၺသီရိ</option><option value="Zabuthiri">ဇမၼူသီရိ</option><option value="Zeyathiri">ေဇယ်ာသီရိ</option><option value="PyinOoLwin">ျပင္ဦးလြင္</option><option value="Madaya">မတၱရာ</option><option value="Singu">စဥ့္ကူး</option><option value="Thabeikkyin">သပိတ္က်င္း</option><option value="Mogok">မိုးကုတ္</option><option value="Kyaukpadaung">ေက်ာက္ပန္းေတာင္း</option><option value="Kyaukse">ေက်ာက္ဆည္</option><option value="Sintgaing">စဥ့္ကိုင္</option><option value="Myittha">ျမစ္သား</option><option value="TadaU">တံတားဦး</option><option value="Myingyan">ျမင္းၿခံ</option><option value="Thaungtha">ေတာင္သာ</option><option value="Natogyi">ႏြားထိုးႀကီး</option><option value="Nyaung-U">ေညာင္ဦး</option><option value="Meiktila">မိတၳီလာ</option><option value="Mahlaing">မလႈိင္</option><option value="Thazi">သာစည္</option><option value="Wundwin">ဝမ္းတြင္း</option><option value="Pyawbwe">ေပ်ာ္ဘြယ္</option><option value="Yamethin">ရမည္းသင္း</option>');

            }else if(val == "Bago"){
            	$("#township").html('<option value="Bago">ပဲခူး</option><option value="DaikU">ဒိုက္ဦး</option><option value="Kawa">ကဝ</option><option value="Thanatpin">သနပ္ပင္</option><option value="Waw">ေဝါ</option><option value="Nyaunglebin">ေညာင္ေလးပင္</option><option value="Shwegyin">ေရႊက်င္</option><option value="Pyay">ျပည္</option><option value="Paukkaung">ေပါက္ေခါင္း</option><option value="Thegon">သဲကုန္း</option><option value="Shwedaung">ေရႊေတာင္</option><option value="Padaung">ပန္းေတာင္း</option><option value="Paungde">ေပါင္းတည္</option><option value="Nattalin">နတ္တလင္း</option><option value="Zigon">ဇီးကုန္း</option><option value="Tharrawaddy">သာယာဝတီ</option><option value="Gyobingauk">ႀကိဳ ႔ပင္ေကာက္</option><option value="Letpadan">လက္ပံတန္း</option><option value="Minhla">မင္းလွ</option><option value="Monyo">မိုးညိဳ</option><option value="Okpho">အုတ္ဖို</option><option value="Taungoo">ေတာင္ငူ</option><option value="Oktwin">အုတ္တြင္း</option><option value="Tantabin">ထန္းတပင္</option><option value="Yedashe">ေရတာရွည္</option><option value="Pyu">ျဖဴ း</option><option value="Kyauktaga">ေက်ာက္တံခါး</option><option value="Kyaukkyi">ေက်ာက္ႀကီး</option><option value="HpaYarGyi">ဘုရားႀကီး </option>');

            }else if(val == "Ayeyarwady"){
            	$("#township").html('<option value="Bogale">ဘိုကေလး</option><option value="Danubyu">ဓႏုျဖဴ</option><option value="Einme">အိမ္မဲ</option><option value="Hinthada">ဟသၤာတ</option><option value="Ingapu">အဂၤပူ</option><option value="Kangyidaunt">ကန္ႀကီးေထာင့္</option><option value="Kyaiklat">က်ိဳက္လတ္</option><option value="Kyangin">ႀကံခင္း</option><option value="Kyaunggon">ေက်ာင္းကုန္း</option><option value="Kyonpyaw">က်ံဳေပ်ာ္</option><option value="Labutta">လပြတၱာ</option><option value="Lemyethna">ေလးမ်က္ႏွာ</option><option value="Maubin">မအူပင္</option><option value="Mawlamyinegyun">ေမာ္လၿမိဳင္ကၽြန္း</option><option value="Myanaung">ျမန္ေအာင္</option><option value="Myaungmya">ေျမာင္းျမ</option><option value="Ngapudaw">ငပုေတာ</option><option value="Nyaungdon">ေညာင္တုန္း</option><option value="Pantanaw">ပန္းတေနာ္</option><option value="Pathein">ပုသိမ္</option><option value="Pyapon">ဖ်ာပံု</option><option value="Thabaung">သာေပါင္း</option><option value="Wakema">ဝါးခယ္မ</option><option value="Yegyi">ေရၾကည္</option><option value="Zalun">ဇလြန္</option>');

            }else if(val == "Magway"){
            	$("#township").html('<option value="Aunglan">ေအာင္လံ</option><option value="Chauk">ေခ်ာက္</option><option value="Gangaw">ဂန္႔ေဂါ</option><option value="Kamma">ကံမ</option><option value="Magway">မေကြး</option><option value="Minbu">မင္းဘူး</option><option value="Mindon">မင္းတုန္း</option><option value="Minhla">မင္းလွ</option><option value="Myaing">ၿမိဳင္</option><option value="Myothit">ၿမိဳ ႔သစ္</option><option value="Natmauk">နတ္ေမာက္</option><option value="Ngape">ငဖဲ</option><option value="Pakokku">ပခုကၠဴ</option><option value="Pauk">ေပါက္</option><option value="Pwintbyu">ပြင့္ျဖဴ</option><option value="Salin">စလင္း</option><option value="Saw">ေဆာ</option><option value="Seikphyu">ဆိပ္ျဖဴ</option><option value="Sidoktaya">ေစတုတၱရာ</option><option value="Sinbaungwe">ဆင္ေပါင္ဝဲ</option><option value="Taungdwingyi">ေတာင္တြင္းႀကီး</option><option value="Thayet">သရပ္</option><option value="Tilin">ထီးလင္း</option><option value="Yenangyaung">ေရနံေခ်ာင္း</option><option value="Yesagyo">ေရစႀကိဳ</option>');

            }else if(val == "Sagaing"){
            	$("#township").html('<option value="Sagaing">စစ္ကိုင္း</option><option value="Monywa">မံုရြာ</option><option value="Shwebo">ေရႊဘို</option><option value="Tabayin">ဒီပဲယင္း</option><option value="Katha">ကသာ</option><option value="Ayadaw">အရာေတာ္</option><option value="Banmauk">ဗန္းေမာက္</option><option value="Budalin">မုတလင္</option><option value="ChaungU">ေခ်ာင္ဦး</option><option value="Hkamti">ခႏၱီး</option><option value="Homalin">ဟုမၼလင္း</option><option value="Indaw">အင္းေတာ္</option><option value="Kale">ကေလး</option><option value="Kalewa">ကေလးဝ</option><option value="kanbalu">ကန္႔ဘလူ</option><option value="Kani">ကနီး</option><option value="Kawlin">ေကာလင္း</option><option value="KhinU">ခင္ဦး</option><option value="Kyunhla">ကၽြန္းလွ</option><option value="Lahe">လဟယ္</option><option value="Mawlaik">ေမာ္လိုက္</option><option value="Mingin">မင္းကင္း</option><option value="Myaung">ၿမိဳင္</option><option value="Myinmu">ျမင္းမူ</option><option value="Nanyun">နန္းယြန္း</option><option value="Pale">ပုလဲ</option><option value="Paungbyin">ေဖာင္းျပင္</option><option value="Pinlebu">ပင္လယ္ဘူး</option><option value="Salingyi">ဆားလင္းႀကီး</option><option value="Tamu">တမူး</option><option value="Taze">တန္႔ဆည္</option><option value="Tigyaing">ထီးခ်ိဳင့္</option><option value="Wetlet">ဝက္လက္</option><option value="Wuntho">ဝန္းသို</option><option value="YeU">ေရဦး</option><option value="Yinmabin">ယင္းမာပင္</option>');

            }else if(val == "Tanintharyi"){
            	$("#township").html('<option value="Dawei">ထားဝယ္</option><option value="Kawthoung">ေကာ့ေသာင္း</option><option value="Myeik">ၿမိတ္</option><option value="Bokpyin">ဘုတ္ျပင္း</option><option value="Kyunsu">ကၽြန္းစု</option><option value="Palaw">ပူေလာ</option><option value="Tanintharyi">တနသၤာရီ</option><option value="Thayetchaung">သရက္ေခ်ာင္း</option><option value="Yebyu">ေရျဖဴ</option>');
            
            }else if(val == "Shan"){
            	$("#township").html('<option value="Taunggyi">ေတာင္ႀကီး</option><option value="Kengtung">က်ိဳင္းတံု</option><option value="Tachileik">တာခ်ီလိတ္</option><option value="Hsipaw">သီေပါ</option><option value="Kyuakme">ေက်ာက္မဲ</option><option value="Lashio">လား႐ႈိး</option><option value="Muse">မူဆယ္</option><option value="Nawnghkio">ေနာင္ခ်ိဳ</option><option value="Hopong">ဟိုပံုး</option><option value="Kalaw">ကေလာ</option><option value="Loilen">လိြဳင္လင္</option><option value="Nyaungshwe">ေညာင္ေရႊ</option><option value="Pindaya">ပင္းတယ</option><option value="Pinlaung">ပင္ေလာင္း</option><option value="Matman">မက္မန္း</option><option value="Monghpyak">မိုင္းျဖတ္</option><option value="Monghsat">မိုင္းဆတ္</option><option value="Mongkhet">မိုင္းခတ္</option><option value="Mongla">မိုင္းလား</option><option value="Mongping">မိုင္းျပင္း</option><option value="Mongton">မိုင္းတုန္း</option><option value="Mongyang">မိုင္းယန္း</option><option value="Mongyawng">မိုင္းေယာင္း</option><option value="Hopang">ဟိုပန္</option><option value="Hseni">သိႏၷီ</option><option value="Konkyan">ကုန္းၾကမ္း</option><option value="Kunlong">ကြမ္းလံု</option><option value="Kutkai">ကြတ္ခိုင္</option><option value="Laukkaing">ေလာက္ကိုင္</option><option value="Mabein">မဘိန္း</option><option value="Mongmao">မိုင္းေမာ</option><option value="Mongmit">မိုးမိတ္</option><option value="Mongyai">မိုင္းရယ္</option><option value="Namhsan">နမ့္ဆန္</option><option value="Namtu">နမၼတူ</option><option value="Nanhkan">နမ့္ခမ္း</option><option value="Pangsang">ပန္ဆန္း</option><option value="Pangwaun">ပန္ဝိုင္</option><option value="Tangyan">တန္႔ယန္း</option><option value="Hsihseng">ဆီဆိုင္</option><option value="Kunhing">ကြန္ဟိန္း</option><option value="Kyethi">ေက်းသီး</option><option value="Laihka">လဲခ်ား</option><option value="Langkho">လင္းေခး</option><option value="Lawksawk">ရပ္ေစာက္</option><option value="Mawkmai">ေမာက္မယ္</option><option value="Monghsu">မိုင္း႐ႈး</option><option value="Mongkaung">မိုင္းေကာင္း</option><option value="Mongnai">မိုးနဲ</option><option value="Mongpan">မိုင္းပန္</option><option value="Nansang">နမ့္စန္</option><option value="Pekon">ဖယ္ခံု</option><option value="Ywangan">ရြာငံ</option>');
            
            }else if(val == "Kayin"){
            	$("#township").html('<option value="HpaAn">ဘားအံ</option><option value="Kawkareik">ေကာ့ကရိတ္</option><option value="Myawaddy">ျမဝတီ</option><option value="Thandaung">သံေတာင္</option><option value="Hlaingbwe">လိႈင္းဘြဲ ႔</option><option value="Hpapun">ဖာပြန္</option><option value="KyainSeikgyi">ၾကာအင္းဆိပ္ႀကီး</option>');
            
            }else if(val == "Mon"){
            	$("#township").html('<option value="Kyaikto">က်ိဳက္ထို</option><option value="Mawlamyine">ေမာ္လၿမိဳင္</option><option value="Thaton">သထံု</option><option value="Bilin">ဘီးလင္း</option><option value="Chaungzon">ေခ်ာင္းဆံု</option><option value="Kyaikmaraw">က်ိဳက္မေရာ</option><option value="Mudon">မုဒံု</option><option value="Paung">ေပါင္</option><option value="Thanbyuzayat">သံျဖဴဇရပ္</option><option value="Ye">ေရး</option>');
            
            }else if(val == "Rakhine"){
            	$("#township").html('<option value="Sittwe">စစ္ေတြ</option><option value="Thandwe">သံတြဲ</option><option value="Toungup">ေတာင္ကုတ္</option><option value="Ann">အမ္း</option><option value="Buthidaung">ဘူးသီးေတာင္</option><option value="Gwa">ဂြ</option><option value="Kyaukpyu">ေက်ာက္ျဖဴ</option><option value="Kyauktaw">ေက်ာက္ေတာ္</option><option value="Maungdaw">ေမာင္ေတာ</option><option value="Minbya">မင္းျပား</option><option value="MraukU">ေျမာက္ဦး</option><option value="Munaung">မာန္ေအာင္</option><option value="Myebon">ေျမပံု</option><option value="Pauktaw">ေပါက္ေတာ</option><option value="Ponnagyun">ပုဏၰားကၽြန္း</option><option value="Ramree">ရမ္းၿဗဲ</option><option value="Rathedaung">ရေသ့ေတာင္</option>');
            
            }else if(val == "Chin"){
            	$("#township").html('<option value="Hakha">ဟားခါး</option><option value="Mindat">မင္းတပ္</option><option value="Falam">ဖလန္း</option><option value="Htantlang">ထန္တလန္</option><option value="Kanpetlet">ကန္ပက္လက္</option><option value="Madupi">မတူပီ</option><option value="Paletwa">ပလက္ဝ</option><option value="Tiddim">တီးတိန္</option><option value="Tonzang">တြမ္းဇံ</option>');
            
            }else if(val == "Kachin"){
            	$("#township").html('<option value="Myitkyina">ျမစ္ႀကီးနား</option><option value="PutaO">ပူတာအို</option><option value="Bhamo">ဗန္းေမာ္</option><option value="Hpakan">ဖားကန္႔</option><option value="Mogaung">မိုးေကာင္း</option><option value="Mohnyin">မိုးၫွင္း</option><option value="Momauk">မိုးေမာက္</option><option value="Shwegu">ေရႊကူ</option><option value="Injangyang">အင္ဂ်န္းယန္</option><option value="Kawnglanghpu">ေခါင္လံဖူး</option><option value="Machanbaw">မခ်မ္းေဘာ</option><option value="Mansi">မံစီ</option><option value="Nogmung">ေနာင္မြန္း</option><option value="Sumprabum">ဆြမ္ပရာဘြမ္</option><option value="Tanai">တႏိုင္း</option><option value="Tsawlaw">ေဆာ့ေလာ္</option><option value="Waingmaw">ဝိုင္းေမာ္</option>');
            
            }else if(val == "Kayah"){
            	$("#township").html('<option value="Loikaw">လိြဳင္ေကာ္</option><option value="Bawlakhe">ေဘာလခဲ</option><option value="Demoso">ဒီေမာဆို</option><option value="Hpasawng">ဖားေဆာင္း</option><option value="Hpruso">ဖ႐ႈးဆိုး</option><option value="Mese">မယ္ဆဲ့</option><option value="Shadaw">ရွားေတာ</option>');
            }
        })
    })
</script>