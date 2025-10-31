@extends('layout/myanmarMaster')

@section('title', 'Upload Post')
	
@section('content')
	
	<div class="container mt-5" align="center" style="padding: 3%; border-radius: 4%; background: #fafafa;">
		<div class="col-md-8 col-md-offset-2" align="left">
			<h3>ေျကာ္ျငာတင္ရန္</h3>
			<hr class="bg-success w-100">
			<form method="POST" enctype="multipart/form-data">
				{{csrf_field()}}
				@foreach($errors->all() as $error)
					<p class="alert alert-danger">{{$error}}</p>
				@endforeach
				@if(session('postFail'))
					<p class="alert alert-danger">{{session('postFail')}}</p>
				@endif
				@if(session('notEnoughCredit'))
					<p class="alert alert-danger">{{session('notEnoughCredit')}}</p>
				@endif
				@if(session('noSpecialPost'))
					<p class="alert alert-danger">{{session('noSpecialPost')}}</p>
				@endif
			   <div class="form-group mt-4" align="left">
			    <label for="title">ေျကာ္ျငာေခါင္းစဥ္</label>
			    <input type="text" class="form-control" name="title" placeholder="ေျကာ္ျငာေခါင္းစဥ္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="contractType">စာခ်ဳပ္ပံုစံ</label>
			    <select class="form-control w-100" name="contractType" style="padding: 5px;">
			    	<option value="Sell">အေရာင္း</option>
			    	<option value="Rent">အငှား</option>
			    </select>
			   </div>

			   <div class="form-group mt-4" align="left">
			   	<label for="type">အမ်ိဳးအစား</label>
			    <select class="form-control w-100" name="type" style="padding: 5px;">
			    	<option value="Apartment">တိုက္ခန္း</option>
			    	<option value="Condo">ကြန္ဒို</option>
			    	<option value="House">လံုးခ်င္းအိမ္</option>
			    	<option value="Land">ေျမကြက္ ၊ ျခံကြက္</option>
			    	<option value="Office">ရုံးခန္း</option>
			    	<option value="Shop">ဆိုင္ခန္း</option>
			    	<option value="Industry">စက္မှုဇုန္</option>
			    	<option value="Others">အျခား</option>
			    </select>
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="price">ေဈးႏွုန္း (ဥပမာ ၁ = ၁ သိန္း)</label>
			    <input type="number" step="any" class="form-control" name="price" placeholder="ေဈးႏွုန္းထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="bedroom">အိပ္ခန္း</label>
			    <input type="number" class="form-control" name="bedroom" placeholder="အိပ္ခန္းအေရအတြက္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="bathroom">ေရခ်ိိဳးခန္း​</label>
			    <input type="number" class="form-control" name="bathroom" placeholder="ေရခ်ိိဳးခန္း​အေရအတြက္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="region">တိုင္းႏွင့္ျပည္နယ္</label>
			    <select id="region" class="form-control w-100" name="region" style="padding: 5px;">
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

			   <div class="form-group mt-4" align="left">
			    <label for="township">ၿမိဳ ႔နယ္</label>
			    <select id="township" class="form-control w-100" name="township" style="padding: 5px;">
			    	<!-- Yangon Region (44) -->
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

			   <div class="form-group mt-4" align="left">
			    <label for="phone">ဖုန္းနံပါတ္</label>
			    <input type="text" class="form-control" name="phone" placeholder="ဖုန္းနံပါတ္ထည့္သြင္းပါ">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="phone">ဓာတ္ပံု</label>
			    <input class="form-control" name="file[]" multiple type="file" accept="image/*">
			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="specialPost">အထူးေျကာ္ျငာ</label>&nbsp;&nbsp;
			     <!-- <input type="checkbox" class="checkbox" name="specialPost"> -->
			    <select class="form-control w-100" name="specialPost" style="padding: 5px;">
			    	<option value="Yes">လုပ္မည္</option>
			    	<option value="No">မလုပ္ပါ</option>
			    </select>
			    
			    <p class="mt-2" style="font-size: 14px;">အထူးေျကာ္ျငာသည္ သင္၏ေျကာ္ျငာကိုထိပ္ဆံုးေနရာတြင္အလွည့္က် "တစ္လ" ျကာေဖာ္ျပေပးမွာျဖစ္ပါတယ္။ အကယ္၍သင္သည္ <b>Package</b> မ်ားကိုဝယ္ယူထားပါက အထူးေျကာ္ျငာမ်ားကိုမ်ားစြာသက္သာေသာေဈးနွုန္းျဖင့္ရရံုသာမက အျခားအက်ိဳးေက်းဇူးမ်ားကိုပါရရွိပါမည္။ <b>Package</b> မ်ားအေျကာင္းစံုစမ္းလိုပါကေအာက္ပါဖုန္းနံပါတ္ေတြထဲကတစ္ခုကို အခုဘဲဆက္သြယ္လိုက္ပါ။<br>09-955 063 982, 09-955 063 983, 09-955 063 984</p> 
			    <a href="{{url('/myanmar/user/buy/credit/page')}}" class="btn btn-success">ခရက္ဒစ္ပိြဳင့္ဝယ္ရန္</a>
 			   </div>

			   <div class="form-group mt-4" align="left">
			    <label for="description">အေျကာင္းအရာမ်ား</label>
			    <textarea class="form-control" rows="7" name="description" placeholder="အေျကာင္းအရာမ်ားထည့္သြင္းရန္"></textarea>
			   </div>
			  	<button type="submit" class="btn btn-dark mt-2 w-100">Upload Post</button>
			</form>
			<div class="alert alert-warning mt-3 d-none">
				<p>အခြန္ ၅% ေပးေဆာင္ရပါမည္ ။ ရိုးရိုးေျကာ္ျငာဆိုပါက ၁၅၀၀၀ က်ပ္၏ ၅% ျဖစ္ေသာ ၇၅၀ က်ပ္ေပးေဆာင္ရမည္ ။ အထူးေျကာ္ျငာဆုိပါက ၃၀၀၀၀ က်ပ္၏ ၅% ျဖစ္ေသာ ၁၅၀၀ က်ပ္ေပးေဆာင္ရမည္ ။</p>
			</div>
		</div>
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

            }if(val == "Tanintharyi"){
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