@extends('layout/master')

@section('title', 'Sale Page')

@section('content')

<style type="text/css">
	#myCard {
		transition: 0.3s;
	}

	#myCard:hover {
		box-shadow: 0px 0px 25px #000;
	}

	h5,
	p,
	spanP {
		font-weight: bold;
	}

	.titleSpan {
		font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
	}
</style>

<div class="container mt-5 d-block d-sm-none">
	<button class="btn btn-danger w-100" type="button" data-toggle="collapse" data-target="#collapseExample"
		aria-expanded="false" aria-controls="collapseExample"
		style="border-radius: 0px !important; font-size: 18px;"> Click here to
		search&nbsp;&nbsp;<i class="fas fa-search"></i></button>
</div>

<div class="collapse d-sm-block" id="collapseExample">
	<div class="container mt-4 d-block">
		<div class="row">
			<div class="col-md-12">
				<form method="POST">
					{{csrf_field()}}
					<div class="row">
						<div class="col-md-3 mt-3">
							<h4 class="mb-3" style="font-family: Berlin Sans FB; font-weight: normal;">Region</h4>
							<select id="region" class="form-control" name="region"
								style="font-family: Berlin Sans FB; height: 50px;">
								<option value="" disabled selected>Choose Region ...</option>
								<option value="Yangon">Yangon</option>
								<option value="Mandalay">Mandalay</option>
								<option value="Bago">Bago</option>
								<option value="Ayeyarwady">Ayeyarwady</option>
								<option value="Magway">Magway</option>
								<option value="Sagaing">Sagaing</option>
								<option value="Tanintharyi">Tanintharyi</option>
								<option value="Shan">Shan</option>
								<option value="Kayin">Kayin</option>
								<option value="Mon">Mon</option>
								<option value="Rakhine">Rakhine</option>
								<option value="Chin">Chin</option>
								<option value="Kachin">Kachin</option>
								<option value="Kayah">Kayah</option>
							</select>
						</div>
						<div class="col-md-3 mt-3">
							<h4 class="mb-3" style="font-family: Berlin Sans FB; font-weight: normal;">Township</h4>

							<select id="township" class="form-control" name="township"
								style="font-family: Berlin Sans FB; height: 50px;">
								<option value="" disabled selected>Choose Township ...</option>
								<!-- Yangon Region (44) -->
								<option value="Lanmadaw">Lanmadaw</option>
								<option value="Latha">Latha</option>
								<option value="Kyauktada">Kyauktada</option>
								<option value="Pabedan">Pabedan</option>
								<option value="Pazundaung">Pazundaung</option>
								<option value="Ahlone">Ahlone</option>
								<option value="Kyeemyindaing">Kyeemyindaing</option>
								<option value="Sanchaung">Sanchaung</option>
								<option value="Bahan">Bahan</option>
								<option value="Botahtaung">Botahtaung</option>
								<option value="Mingalartaungnyunt">Mingalartaungnyunt</option>
								<option value="Tamwe">Tamwe</option>
								<option value="Yankin">Yankin</option>
								<option value="Dagon">Dagon</option>
								<option value="DagonEast">Dagon Myothit (East)</option>
								<option value="DagonNorth">Dagon Myothit (North)</option>
								<option value="DagonSouth">Dagon Myothit (South)</option>
								<option value="DagonSeik">Dagon Myothit (Seikkan)</option>
								<option value="Kamaryut">Kamaryut</option>
								<option value="Insein">Insein</option>
								<option value="Hlaing">Hlaing</option>
								<option value="Hlaingtharyar">Hlaingtharyar</option>
								<option value="Mayangon">Mayangon</option>
								<option value="Mingaladon">Mingaladon</option>
								<option value="NorthOkkalapa">North Okkalapa</option>
								<option value="SouthOkkalapa">South Okkalapa</option>
								<option value="Thingangyun">Thingangyun</option>
								<option value="Thaketa">Thaketa</option>
								<option value="Thanlyin">Thanlyin</option>
								<option value="Dala">Dala</option>
								<option value="Dawbon">Dawbon</option>
								<option value="Hmawbi">Hmawbi</option>
								<option value="Hlegu">Hlegu</option>
								<option value="Htantabin">Htantabin</option>
								<option value="Kawhmu">Kawhmu</option>
								<option value="Kayan">Kayan</option>
								<option value="Kungyangon">Kungyangon</option>
								<option value="Shwepyithar">Shwepyithar</option>
								<option value="Taikkyi">Taikkyi</option>
								<option value="Thongwa">Thongwa</option>
								<option value="Twantay">Twantay</option>
								<option value="Kyauktan">Kyauktan</option>
								<option value="Seikgyikanaungto">Seikgyikanaungto</option>
								<option value="PalaeMyothit">Palae Myothit</option>


								<!-- Mandalay Region (36) -->
								<option value="AungMyayTharZan">Aung Myay Thar Zan</option>
								<option value="ChanAyeTharZan">Chan Aye Thar Zan</option>
								<option value="MaharAungMyay">Mahar Aung Myay</option>
								<option value="ChanMyaTharSi">Chan Mya Thar Si</option>
								<option value="PyiGyiTanKon">Pyi Gyi Tan Kon</option>
								<option value="Amarapura">Amarapura</option>
								<option value="PaTheinGyi">Pa Thein Gyi</option>
								<option value="NayPyiTaw">Nay Pyi Taw</option>
								<option value="Pyinmana">Pyinmana</option>
								<option value="Tatkon">Tatkon</option>
								<option value="Lewe">Lewe</option>
								<option value="Dekkhinathiri">Dekkhinathiri</option>
								<option value="Ottarathiri">Ottarathiri</option>
								<option value="Pobbathiri">Pobbathiri</option>
								<option value="Zabuthiri">Zabuthiri</option>
								<option value="Zeyathiri">Zeyathiri</option>
								<option value="PyinOoLwin">Pyin Oo Lwin</option>
								<option value="Madaya">Madaya</option>
								<option value="Singu">Singu</option>
								<option value="Thabeikkyin">Thabeikkyin</option>
								<option value="Mogok">Mogok</option>
								<option value="Kyaukpadaung">Kyaukpadaung</option>
								<option value="Kyaukse">Kyaukse</option>
								<option value="Sintgaing">Sintgaing</option>
								<option value="Myittha">Myittha</option>
								<option value="TadaU">Tada-U</option>
								<option value="Myingyan">Myingyan</option>
								<option value="Thaungtha">Thaungtha</option>
								<option value="Natogyi">Natogyi</option>
								<option value="Nyaung-U">Nyaung-U</option>
								<option value="Meiktila">Meiktila</option>
								<option value="Mahlaing">Mahlaing</option>
								<option value="Thazi">Thazi</option>
								<option value="Wundwin">Wundwin</option>
								<option value="Pyawbwe">Pyawbwe</option>
								<option value="Yamethin">Yamethin</option>

								<!-- Bago Region (29) -->
								<option value="Bago">Bago</option>
								<option value="DaikU">Daik-U</option>
								<option value="Kawa">Kawa</option>
								<option value="Thanatpin">Thanatpin</option>
								<option value="Waw">Waw</option>
								<option value="Nyaunglebin">Nyaunglebin</option>
								<option value="Shwegyin">Shwegyin</option>
								<option value="Pyay">Pyay</option>
								<option value="Paukkaung">Paukkaung</option>
								<option value="Thegon">Thegon</option>
								<option value="Shwedaung">Shwedaung</option>
								<option value="Padaung">Padaung</option>
								<option value="Paungde">Paungde</option>
								<option value="Nattalin">Nattalin</option>
								<option value="Zigon">Zigon</option>
								<option value="Tharrawaddy">Tharrawaddy</option>
								<option value="Gyobingauk">Gyobingauk</option>
								<option value="Letpadan">Letpadan</option>
								<option value="Minhla">Minhla</option>
								<option value="Monyo">Monyo</option>
								<option value="Okpho">Okpho</option>
								<option value="Taungoo">Taungoo</option>
								<option value="Oktwin">Oktwin</option>
								<option value="Tantabin">Tantabin</option>
								<option value="Yedashe">Yedashe</option>
								<option value="Pyu">Pyu</option>
								<option value="Kyauktaga">Kyauktaga</option>
								<option value="Kyaukkyi">Kyaukkyi</option>
								<option value="HpaYarGyi">Hpa Yar Gyi</option>

								<!-- Ayeyarwady Region (25) -->
								<option value="Bogale">Bogale</option>
								<option value="Danubyu">Danubyu</option>
								<option value="Einme">Einme</option>
								<option value="Hinthada">Hinthada</option>
								<option value="Ingapu">Ingapu</option>
								<option value="Kangyidaunt">Kangyidaunt</option>
								<option value="Kyaiklat">Kyaiklat</option>
								<option value="Kyangin">Kyangin</option>
								<option value="Kyaunggon">Kyaunggon</option>
								<option value="Kyonpyaw">Kyonpyaw</option>
								<option value="Labutta">Labutta</option>
								<option value="Lemyethna">Lemyethna</option>
								<option value="Maubin">Maubin</option>
								<option value="Mawlamyinegyun">Mawlamyinegyun</option>
								<option value="Myanaung">Myanaung</option>
								<option value="Myaungmya">Myaungmya</option>
								<option value="Ngapudaw">Ngapudaw</option>
								<option value="Nyaungdon">Nyaungdon</option>
								<option value="Pantanaw">Pantanaw</option>
								<option value="Pathein">Pathein</option>
								<option value="Pyapon">Pyapon</option>
								<option value="Thabaung">Thabaung</option>
								<option value="Wakema">Wakema</option>
								<option value="Yegyi">Yegyi</option>
								<option value="Zalun">Zalun</option>

								<!-- Magway Region (25)  -->
								<option value="Aunglan">Aunglan</option>
								<option value="Chauk">Chauk</option>
								<option value="Gangaw">Gangaw</option>
								<option value="Kamma">Kamma</option>
								<option value="Magway">Magway</option>
								<option value="Minbu">Minbu</option>
								<option value="Mindon">Mindon</option>
								<option value="Minhla">Minhla</option>
								<option value="Myaing">Myaing</option>
								<option value="Myothit">Myothit</option>
								<option value="Natmauk">Natmauk</option>
								<option value="Ngape">Ngape</option>
								<option value="Pakokku">Pakokku</option>
								<option value="Pauk">Pauk</option>
								<option value="Pwintbyu">Pwintbyu</option>
								<option value="Salin">Salin</option>
								<option value="Saw">Saw</option>
								<option value="Seikphyu">Seikphyu</option>
								<option value="Sidoktaya">Sidoktaya</option>
								<option value="Sinbaungwe">Sinbaungwe</option>
								<option value="Taungdwingyi">Taungdwingyi</option>
								<option value="Thayet">Thayet</option>
								<option value="Tilin">Tilin</option>
								<option value="Yenangyaung">Yenangyaung</option>
								<option value="Yesagyo">Yesagyo</option>

								<!-- Sagaing Region (36) -->
								<option value="Sagaing">Sagaing</option>
								<option value="Monywa">Monywa</option>
								<option value="Shwebo">Shwebo</option>
								<option value="Tabayin">Tabayin</option>
								<option value="Katha">Katha</option>
								<option value="Ayadaw">Ayadaw</option>
								<option value="Banmauk">Banmauk</option>
								<option value="Budalin">Budalin</option>
								<option value="ChaungU">Chaung-U</option>
								<option value="Hkamti">Hkamti</option>
								<option value="Homalin">Homalin</option>
								<option value="Indaw">Indaw</option>
								<option value="Kale">Kale</option>
								<option value="Kalewa">Kalewa</option>
								<option value="kanbalu">kanbalu</option>
								<option value="Kani">Kani</option>
								<option value="Kawlin">Kawlin</option>
								<option value="KhinU">Khin-U</option>
								<option value="Kyunhla">Kyunhla</option>
								<option value="Lahe">Lahe</option>
								<option value="Mawlaik">Mawlaik</option>
								<option value="Mingin">Mingin</option>
								<option value="Myaung">Myaung</option>
								<option value="Myinmu">Myinmu</option>
								<option value="Nanyun">Nanyun</option>
								<option value="Pale">Pale</option>
								<option value="Paungbyin">Paungbyin</option>
								<option value="Pinlebu">Pinlebu</option>
								<option value="Salingyi">Salingyi</option>
								<option value="Tamu">Tamu</option>
								<option value="Taze">Taze</option>
								<option value="Tigyaing">Tigyaing</option>
								<option value="Wetlet">Wetlet</option>
								<option value="Wuntho">Wuntho</option>
								<option value="YeU">Ye-U</option>
								<option value="Yinmabin">Yinmabin</option>

								<!-- Tanintharyi Region (9) -->
								<option value="Dawei">Dawei</option>
								<option value="Kawthoung">Kawthoung</option>
								<option value="Myeik">Myeik</option>
								<option value="Bokpyin">Bokpyin</option>
								<option value="Kyunsu">Kyunsu</option>
								<option value="Palaw">Palaw</option>
								<option value="Tanintharyi">Tanintharyi</option>
								<option value="Thayetchaung">Thayetchaung</option>
								<option value="Yebyu">Yebyu</option>

								<!-- Shan State (53) -->
								<option value="Taunggyi">Taunggyi</option>
								<option value="Kengtung">Kengtung</option>
								<option value="Tachileik">Tachileik</option>
								<option value="Hsipaw">Hsipaw</option>
								<option value="Kyuakme">Kyuakme</option>
								<option value="Lashio">Lashio</option>
								<option value="Muse">Muse</option>
								<option value="Nawnghkio">Nawnghkio</option>
								<option value="Hopong">Hopong</option>
								<option value="Kalaw">Kalaw</option>
								<option value="Loilen">Loilen</option>
								<option value="Nyaungshwe">Nyaungshwe</option>
								<option value="Pindaya">Pindaya</option>
								<option value="Pinlaung">Pinlaung</option>
								<option value="Matman">Matman</option>
								<option value="Monghpyak">Monghpyak</option>
								<option value="Monghsat">Monghsat</option>
								<option value="Mongkhet">Mongkhet</option>
								<option value="Mongla">Mongla</option>
								<option value="Mongping">Mongping</option>
								<option value="Mongton">Mongton</option>
								<option value="Mongyang">Mongyang</option>
								<option value="Mongyawng">Mongyawng</option>
								<option value="Hopang">Hopang</option>
								<option value="Hseni">Hseni</option>
								<option value="Konkyan">Konkyan</option>
								<option value="Kunlong">Kunlong</option>
								<option value="Kutkai">Kutkai</option>
								<option value="Laukkaing">Laukkaing</option>
								<option value="Mabein">Mabein</option>
								<option value="Mongmao">Mongmao</option>
								<option value="Mongmit">Mongmit</option>
								<option value="Mongyai">Mongyai</option>
								<option value="Namhsan">Namhsan</option>
								<option value="Namtu">Namtu</option>
								<option value="Nanhkan">Nanhkan</option>
								<option value="Pangsang">Pangsang</option>
								<option value="Pangwaun">Pangwaun</option>
								<option value="Tangyan">Tangyan</option>
								<option value="Hsihseng">Hsihseng</option>
								<option value="Kunhing">Kunhing</option>
								<option value="Kyethi">Kyethi</option>
								<option value="Laihka">Laihka</option>
								<option value="Langkho">Langkho</option>
								<option value="Lawksawk">Lawksawk</option>
								<option value="Mawkmai">Mawkmai</option>
								<option value="Monghsu">Monghsu</option>
								<option value="Mongkaung">Mongkaung</option>
								<option value="Mongnai">Mongnai</option>
								<option value="Mongpan">Mongpan</option>
								<option value="Nansang">Nansang</option>
								<option value="Pekon">Pekon</option>
								<option value="Ywangan">Ywangan</option>

								<!-- Kayin State (7) -->
								<option value="HpaAn">Hpa-An</option>
								<option value="Kawkareik">Kawkareik</option>
								<option value="Myawaddy">Myawaddy</option>
								<option value="Thandaung">Thandaung</option>
								<option value="Hlaingbwe">Hlaingbwe</option>
								<option value="Hpapun">Hpapun</option>
								<option value="KyainSeikgyi">Kyain Seikgyi</option>

								<!-- Mon State (10) -->
								<option value="Kyaikto">Kyaikto</option>
								<option value="Mawlamyine">Mawlamyine</option>
								<option value="Thaton">Thaton</option>
								<option value="Bilin">Bilin</option>
								<option value="Chaungzon">Chaungzon</option>
								<option value="Kyaikmaraw">Kyaikmaraw</option>
								<option value="Mudon">Mudon</option>
								<option value="Paung">Paung</option>
								<option value="Thanbyuzayat">Thanbyuzayat</option>
								<option value="Ye">Ye</option>

								<!-- Rakhine State (17) -->
								<option value="Sittwe">Sittwe</option>
								<option value="Thandwe">Thandwe</option>
								<option value="Toungup">Toungup</option>
								<option value="Ann">Ann</option>
								<option value="Buthidaung">Buthidaung</option>
								<option value="Gwa">Gwa</option>
								<option value="Kyaukpyu">Kyaukpyu</option>
								<option value="Kyauktaw">Kyauktaw</option>
								<option value="Maungdaw">Maungdaw</option>
								<option value="Minbya">Minbya</option>
								<option value="MraukU">Mrauk-U</option>
								<option value="Munaung">Munaung</option>
								<option value="Myebon">Myebon</option>
								<option value="Pauktaw">Pauktaw</option>
								<option value="Ponnagyun">Ponnagyun</option>
								<option value="Ramree">Ramree</option>
								<option value="Rathedaung">Rathedaung</option>

								<!-- Chin State (9) -->
								<option value="Hakha">Hakha</option>
								<option value="Mindat">Mindat</option>
								<option value="Falam">Falam</option>
								<option value="Htantlang">Htantlang</option>
								<option value="Kanpetlet">Kanpetlet</option>
								<option value="Madupi">Madupi</option>
								<option value="Paletwa">Paletwa</option>
								<option value="Tiddim">Tiddim</option>
								<option value="Tonzang">Tonzang</option>

								<!-- Kachin State (17) -->
								<option value="Myitkyina">Myitkyina</option>
								<option value="PutaO">Puta-O</option>
								<option value="Bhamo">Bhamo</option>
								<option value="Hpakan">Hpakan</option>
								<option value="Mogaung">Mogaung</option>
								<option value="Mohnyin">Mohnyin</option>
								<option value="Momauk">Momauk</option>
								<option value="Shwegu">Shwegu</option>
								<option value="Injangyang">Injangyang</option>
								<option value="Kawnglanghpu">Kawnglanghpu</option>
								<option value="Machanbaw">Machanbaw</option>
								<option value="Mansi">Mansi</option>
								<option value="Nogmung">Nogmung</option>
								<option value="Sumprabum">Sumprabum</option>
								<option value="Tanai">Tanai</option>
								<option value="Tsawlaw">Tsawlaw</option>
								<option value="Waingmaw">Waingmaw</option>

								<!-- Kayah State (7) -->
								<option value="Loikaw">Loikaw</option>
								<option value="Bawlakhe">Bawlakhe</option>
								<option value="Demoso">Demoso</option>
								<option value="Hpasawng">Hpasawng</option>
								<option value="Hpruso">Hpruso</option>
								<option value="Mese">Mese</option>
								<option value="Shadaw">Shadaw</option>
							</select>
						</div>
						<div class="col-md-3 mt-3">
							<h4 class="mb-3" style="font-family: Berlin Sans FB; font-weight: normal;">Price</h4>
							<select class="form-control" name="price"
								style="font-family: Berlin Sans FB; height: 50px;">
								<option value="100-500">100 to 500 Lakhs</option>
								<option value="500-1000">500 to 1,000 Lakhs</option>
								<option value="1000-10000">1,000 to 10,000 Lakhs</option>
								<option value="10000-50000">10,000 to 50,000 Lakhs</option>
								<option value="50000-9999999999">Above 50,000 Lakhs</option>
							</select>
						</div>
						<div class="col-md-2 mt-3">
							<h4 class="mb-3" style="font-family: Berlin Sans FB; font-weight: normal;">Type</h4>
							<select class="form-control" name="type" style="font-family: Berlin Sans FB; height: 50px;">
								<option value="Apartment">Apartment</option>
								<option value="Condo">Condo</option>
								<option value="House">House</option>
								<option value="Land">Land</option>
								<option value="Office">Office</option>
								<option value="Shop">Shop</option>
								<option value="Industry">Industry</option>
								<option value="Hotel">Hotel</option>
								<option value="Project">Project</option>
								<option value="Others">Others</option>
							</select>
						</div>
						<div class="col-md-1 mt-3">
							<h4 class="mb-3" style="font-family: Raleway; color: #fff;">V</h4>
							<button class="btn btn-dark"
								style="font-family: Berlin Sans FB; height: 50px;">Search</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>



<div class="container mt-5">
	@if(!session('pp'))
	<h2 class="text-secondary" style="font-family: Berlin Sans FB;">All Advertisements</h2>
	<hr class="bg-dark">
	@endif
	<div class="mb-4 mt-5 d-none" style="background: #000; padding: 50px;" align="center">
		<h1 class="text-white">Advertisement Area</h1>
	</div>
	<div class="row mt-2">
		@if(!session('data') && !session('data2') && !session('nodata'))
			@foreach($specialPost as $post) <!--all special post -->
			<div class="col-md-4 mt-1">
				<a id="myParent"
					href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
					style="text-decoration: none; color: #000;">
					<div class="col-md-12" id="myCard">
						<div class="card mt-5">
							@if(unserialize($post->imgs) == null)
							<div class="row">
								<div class="col-md-12">
									<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
											src="{{asset('/imgs/noImg.png')}}"></img></div>
								</div>
								@endif
								@if(unserialize($post->imgs) != null)
								<div class="row">
									<div class="col-md-12">
										<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
												src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
									</div>
									@endif
									<div class="col-md-12">
										<div class="card-body">
											<b><span class="card-title titleSpan"
													style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
											<br><br>
											<span>{{$post->township}}&nbsp;,&nbsp;&nbsp;{{$post->region}}</span>
											<p class="mt-2">{{$post->type}}</p>
											<p class="mt-2">Kyats&nbsp;&nbsp;{{$post->price}}&nbsp;Lakhs</p>
											<span>{{$post->bedroom}}&nbsp;<i
													class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i
													class="fas fa-bath"></i></span>
											<span class="float-right"><i
													class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
											@if($post->specialPost == "Yes")
											<b><span class="text-danger"
													style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special
													Post</span></b>
											@endif
										</div>
									</div>
								</div>
							</div>
						</div>
				</a>
			</div>
			@endforeach <!--all special post -->
		
			@foreach($allPosts as $post) <!-- all post -->
				<div class="col-md-4 mt-1">
					<a id="myParent"
						href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
						style="text-decoration: none; color: #000;">
						<div class="col-md-12" id="myCard">
							<div class="card mt-5">
								@if(unserialize($post->imgs) == null)
								<div class="row">
									<div class="col-md-12">
										<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
												src="{{asset('/imgs/noImg.png')}}"></img></div>
									</div>
									@endif
									@if(unserialize($post->imgs) != null)
									<div class="row">
										<div class="col-md-12">
											<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
													src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
										</div>
										@endif
										<div class="col-md-12">
											<div class="card-body">
												<b><span class="card-title titleSpan"
														style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
												<br><br>
												<span>{{$post->township}}&nbsp;,&nbsp;&nbsp;{{$post->region}}</span>
												<p class="mt-2">{{$post->type}}</p>
												<p class="mt-2">Kyats&nbsp;&nbsp;{{$post->price}}&nbsp;Lakhs</p>
												<span>{{$post->bedroom}}&nbsp;<i
														class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i
														class="fas fa-bath"></i></span>
												<span class="float-right"><i
														class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
												@if($post->specialPost == "Yes")
												<b><span class="text-danger"
														style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special
														Post</span></b>
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
					</a>
				</div>
			@endforeach <!-- all post -->

			<div class="container mt-5">
				{{$specialPost->render()}}
			</div>
		@endif
	</div>

	<div class="container-fluid mt-5">
		@if(session('pp'))
		<h2 class="text-secondary" style="font-family: Berlin Sans FB;">{{session('pp')}}</h2>
		<hr class="bg-dark">
		@endif
		<div class="row" align="left">
			@if(session('data'))
				@foreach(session('data') as $post) <!--search special post -->
				<div class="col-md-4 mt-1">
					<a id="myParent"
						href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
						style="text-decoration: none; color: #000;">
						<div class="col-md-12" id="myCard">
							<div class="card mt-5">
								@if(unserialize($post->imgs) == null)
								<div class="row">
									<div class="col-md-12">
										<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
												src="{{asset('/imgs/noImg.png')}}"></img></div>
									</div>
									@endif
									@if(unserialize($post->imgs) != null)
									<div class="row">
										<div class="col-md-12">
											<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
													src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
										</div>
										@endif
										<div class="col-md-12">
											<div class="card-body">
												<b><span class="card-title titleSpan"
														style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
												<br><br>
												<span>{{$post->township}}&nbsp;,&nbsp;&nbsp;{{$post->region}}</span>
												<p class="mt-2">{{$post->type}}</p>
												<p class="mt-2">Kyats&nbsp;&nbsp;{{$post->price}}&nbsp;Lakhs</p>
												<span>{{$post->bedroom}}&nbsp;<i
														class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i
														class="fas fa-bath"></i></span>
												<span class="float-right"><i
														class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
												@if($post->specialPost == "Yes")
												<b><span class="text-danger"
														style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special
														Post</span></b>
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
					</a>
				</div>
				@endforeach <!--search special post -->
			@endif

			@if(session('data2'))
				@foreach(session('data2') as $post) <!--search normal post -->
				<div class="col-md-4 mt-1">
					<a id="myParent"
						href="{{action('myController@postDetail', ['id' => $post->id, 'locale' => App::getLocale()])}}"
						style="text-decoration: none; color: #000;">
						<div class="col-md-12" id="myCard">
							<div class="card mt-5">
								@if(unserialize($post->imgs) == null)
								<div class="row">
									<div class="col-md-12">
										<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
												src="{{asset('/imgs/noImg.png')}}"></img></div>
									</div>
									@endif
									@if(unserialize($post->imgs) != null)
									<div class="row">
										<div class="col-md-12">
											<div style="height: 300px;"><img class="card-img-top img-fluid w-100 h-100"
													src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img></div>
										</div>
										@endif
										<div class="col-md-12">
											<div class="card-body">
												<b><span class="card-title titleSpan"
														style="font-size: 20px; font-weight: bold;">{{$post->title}}</span></b>
												<br><br>
												<span>{{$post->township}}&nbsp;,&nbsp;&nbsp;{{$post->region}}</span>
												<p class="mt-2">{{$post->type}}</p>
												<p class="mt-2">Kyats&nbsp;&nbsp;{{$post->price}}&nbsp;Lakhs</p>
												<span>{{$post->bedroom}}&nbsp;<i
														class="fas fa-bed"></i></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;<span>{{$post->bathroom}}&nbsp;<i
														class="fas fa-bath"></i></span>
												<span class="float-right"><i
														class="fas fa-eye"></i>&nbsp;{{$post->views}}</span>
												@if($post->specialPost == "Yes")
												<b><span class="text-danger"
														style="border: 1px solid red; padding: 0.5px 2.5px 2.5px 2.5px;">Special
														Post</span></b>
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
					</a>
				</div>
				@endforeach <!--search normal post -->
			@endif

			@if (session('nodata'))
				<h1 align='center'>No Sell Post Found</h1>
			@endif
		</div>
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
                $("#township").html('<option value="Lanmadaw">Lanmadaw</option><option value="Latha">Latha</option><option value="Kyauktada">Kyauktada</option><option value="Pabedan">Pabedan</option><option value="Pazundaung">Pazundaung</option><option value="Ahlone">Ahlone</option><option value="Kyeemyindaing">Kyeemyindaing</option><option value="Sanchaung">Sanchaung</option><option value="Bahan">Bahan</option><option value="Botahtaung">Botahtaung</option><option value="Mingalartaungnyunt">Mingalartaungnyunt</option><option value="Tamwe">Tamwe</option><option value="Yankin">Yankin</option><option value="Dagon">Dagon</option><option value="DagonEast">Dagon Myothit (East)</option><option value="DagonNorth">Dagon Myothit (North)</option><option value="DagonSouth">Dagon Myothit (South)</option><option value="DagonSeik">Dagon Myothit (Seikkan)</option><option value="Kamaryut">Kamaryut</option><option value="Insein">Insein</option><option value="Hlaing">Hlaing</option><option value="Hlaingtharyar">Hlaingtharyar</option><option value="Mayangon">Mayangon</option><option value="Mingaladon">Mingaladon</option><option value="NorthOkkalapa">North Okkalapa</option><option value="SouthOkkalapa">South Okkalapa</option><option value="Thingangyun">Thingangyun</option><option value="Thaketa">Thaketa</option><option value="Thanlyin">Thanlyin</option><option value="Dala">Dala</option><option value="Dawbon">Dawbon</option><option value="Hmawbi">Hmawbi</option><option value="Hlegu">Hlegu</option><option value="Htantabin">Htantabin</option><option value="Kawhmu">Kawhmu</option><option value="Kayan">Kayan</option><option value="Kungyangon">Kungyangon</option><option value="Shwepyithar">Shwepyithar</option><option value="Taikkyi">Taikkyi</option><option value="Thongwa">Thongwa</option><option value="Twantay">Twantay</option><option value="Kyauktan">Kyauktan</option><option value="Seikgyikanaungto">Seikgyikanaungto</option><option value="PalaeMyothit">Palae Myothit</option>');

            }else if(val == "Mandalay"){
            	$("#township").html('<option value="AungMyayTharZan">Aung Myay Thar Zan</option><option value="ChanAyeTharZan">Chan Aye Thar Zan</option><option value="MaharAungMyay">Mahar Aung Myay</option><option value="ChanMyaTharSi">Chan Mya Thar Si</option><option value="PyiGyiTanKon">Pyi Gyi Tan Kon</option><option value="Amarapura">Amarapura</option><option value="PaTheinGyi">Pa Thein Gyi</option><option value="NayPyiTaw">Nay Pyi Taw</option><option value="Pyinmana">Pyinmana</option><option value="Tatkon">Tatkon</option><option value="Lewe">Lewe</option><option value="Dekkhinathiri">Dekkhinathiri</option><option value="Ottarathiri">Ottarathiri</option><option value="Pobbathiri">Pobbathiri</option><option value="Zabuthiri">Zabuthiri</option><option value="Zeyathiri">Zeyathiri</option><option value="PyinOoLwin">Pyin Oo Lwin</option><option value="Madaya">Madaya</option><option value="Singu">Singu</option><option value="Thabeikkyin">Thabeikkyin</option><option value="Mogok">Mogok</option><option value="Kyaukpadaung">Kyaukpadaung</option><option value="Kyaukse">Kyaukse</option><option value="Sintgaing">Sintgaing</option><option value="Myittha">Myittha</option><option value="TadaU">Tada-U</option><option value="Myingyan">Myingyan</option><option value="Thaungtha">Thaungtha</option><option value="Natogyi">Natogyi</option><option value="Nyaung-U">Nyaung-U</option><option value="Meiktila">Meiktila</option><option value="Mahlaing">Mahlaing</option><option value="Thazi">Thazi</option><option value="Wundwin">Wundwin</option><option value="Pyawbwe">Pyawbwe</option><option value="Yamethin">Yamethin</option>');

            }else if(val == "Bago"){
            	$("#township").html('<option value="Bago">Bago</option><option value="DaikU">Daik-U</option><option value="Kawa">Kawa</option><option value="Thanatpin">Thanatpin</option><option value="Waw">Waw</option><option value="Nyaunglebin">Nyaunglebin</option><option value="Shwegyin">Shwegyin</option><option value="Pyay">Pyay</option><option value="Paukkaung">Paukkaung</option><option value="Thegon">Thegon</option><option value="Shwedaung">Shwedaung</option><option value="Padaung">Padaung</option><option value="Paungde">Paungde</option><option value="Nattalin">Nattalin</option><option value="Zigon">Zigon</option><option value="Tharrawaddy">Tharrawaddy</option><option value="Gyobingauk">Gyobingauk</option><option value="Letpadan">Letpadan</option><option value="Minhla">Minhla</option><option value="Monyo">Monyo</option><option value="Okpho">Okpho</option>option value="Okpho">Okpho</option><option value="Taungoo">Taungoo</option><option value="Oktwin">Oktwin</option><option value="Tantabin">Tantabin</option><option value="Yedashe">Yedashe</option><option value="Pyu">Pyu</option><option value="Kyauktaga">Kyauktaga</option><option value="Kyaukkyi">Kyaukkyi</option><option value="HpaYarGyi">Hpa Yar Gyi</option>');

            }else if(val == "Ayeyarwady"){
            	$("#township").html('<option value="Bogale">Bogale</option><option value="Danubyu">Danubyu</option><option value="Einme">Einme</option><option value="Hinthada">Hinthada</option><option value="Ingapu">Ingapu</option><option value="Kangyidaunt">Kangyidaunt</option><option value="Kyaiklat">Kyaiklat</option><option value="Kyangin">Kyangin</option><option value="Kyaunggon">Kyaunggon</option><option value="Kyonpyaw">Kyonpyaw</option><option value="Labutta">Labutta</option><option value="Lemyethna">Lemyethna</option><option value="Maubin">Maubin</option><option value="Mawlamyinegyun">Mawlamyinegyun</option><option value="Myanaung">Myanaung</option><option value="Myaungmya">Myaungmya</option><option value="Ngapudaw">Ngapudaw</option><option value="Nyaungdon">Nyaungdon</option><option value="Pantanaw">Pantanaw</option><option value="Pathein">Pathein</option><option value="Pyapon">Pyapon</option><option value="Thabaung">Thabaung</option><option value="Wakema">Wakema</option><option value="Yegyi">Yegyi</option><option value="Zalun">Zalun</option>');

            }else if(val == "Magway"){
            	$("#township").html('<option value="Aunglan">Aunglan</option><option value="Chauk">Chauk</option><option value="Gangaw">Gangaw</option><option value="Kamma">Kamma</option><option value="Magway">Magway</option><option value="Minbu">Minbu</option><option value="Mindon">Mindon</option><option value="Minhla">Minhla</option><option value="Myaing">Myaing</option><option value="Myothit">Myothit</option><option value="Natmauk">Natmauk</option><option value="Ngape">Ngape</option><option value="Pakokku">Pakokku</option><option value="Pauk">Pauk</option><option value="Pwintbyu">Pwintbyu</option><option value="Salin">Salin</option><option value="Saw">Saw</option><option value="Seikphyu">Seikphyu</option><option value="Sidoktaya">Sidoktaya</option><option value="Sinbaungwe">Sinbaungwe</option><option value="Taungdwingyi">Taungdwingyi</option><option value="Thayet">Thayet</option><option value="Tilin">Tilin</option><option value="Yenangyaung">Yenangyaung</option><option value="Yesagyo">Yesagyo</option>');

            }else if(val == "Sagaing"){
            	$("#township").html('<option value="Sagaing">Sagaing</option><option value="Monywa">Monywa</option><option value="Shwebo">Shwebo</option><option value="Tabayin">Tabayin</option><option value="Katha">Katha</option><option value="Ayadaw">Ayadaw</option><option value="Banmauk">Banmauk</option><option value="Budalin">Budalin</option><option value="ChaungU">Chaung-U</option><option value="Hkamti">Hkamti</option><option value="Homalin">Homalin</option><option value="Indaw">Indaw</option><option value="Kale">Kale</option><option value="Kalewa">Kalewa</option><option value="kanbalu">kanbalu</option><option value="Kani">Kani</option><option value="Kawlin">Kawlin</option><option value="KhinU">Khin-U</option><option value="Kyunhla">Kyunhla</option><option value="Lahe">Lahe</option><option value="Mawlaik">Mawlaik</option><option value="Mingin">Mingin</option><option value="Myaung">Myaung</option><option value="Myinmu">Myinmu</option><option value="Nanyun">Nanyun</option><option value="Pale">Pale</option><option value="Paungbyin">Paungbyin</option><option value="Pinlebu">Pinlebu</option><option value="Salingyi">Salingyi</option><option value="Tamu">Tamu</option><option value="Taze">Taze</option><option value="Tigyaing">Tigyaing</option><option value="Wetlet">Wetlet</option><option value="Wuntho">Wuntho</option><option value="YeU">Ye-U</option><option value="Yinmabin">Yinmabin</option>');

            }else if(val == "Tanintharyi"){
            	$("#township").html('<option value="Dawei">Dawei</option><option value="Kawthoung">Kawthoung</option><option value="Myeik">Myeik</option><option value="Bokpyin">Bokpyin</option><option value="Kyunsu">Kyunsu</option><option value="Palaw">Palaw</option><option value="Tanintharyi">Tanintharyi</option><option value="Thayetchaung">Thayetchaung</option><option value="Yebyu">Yebyu</option>');
            
            }else if(val == "Shan"){
            	$("#township").html('<option value="Taunggyi">Taunggyi</option><option value="Kengtung">Kengtung</option><option value="Tachileik">Tachileik</option><option value="Hsipaw">Hsipaw</option><option value="Kyuakme">Kyuakme</option><option value="Lashio">Lashio</option><option value="Muse">Muse</option><option value="Nawnghkio">Nawnghkio</option><option value="Hopong">Hopong</option><option value="Kalaw">Kalaw</option><option value="Loilen">Loilen</option><option value="Nyaungshwe">Nyaungshwe</option><option value="Pindaya">Pindaya</option><option value="Pinlaung">Pinlaung</option><option value="Matman">Matman</option><option value="Monghpyak">Monghpyak</option><option value="Monghsat">Monghsat</option><option value="Mongkhet">Mongkhet</option><option value="Mongla">Mongla</option><option value="Mongping">Mongping</option><option value="Mongton">Mongton</option><option value="Mongyang">Mongyang</option><option value="Mongyawng">Mongyawng</option><option value="Hopang">Hopang</option><option value="Hseni">Hseni</option><option value="Konkyan">Konkyan</option><option value="Kunlong">Kunlong</option><option value="Kutkai">Kutkai</option><option value="Laukkaing">Laukkaing</option><option value="Mabein">Mabein</option><option value="Mongmao">Mongmao</option><option value="Mongmit">Mongmit</option><option value="Mongyai">Mongyai</option><option value="Namhsan">Namhsan</option><option value="Namtu">Namtu</option><option value="Nanhkan">Nanhkan</option><option value="Pangsang">Pangsang</option><option value="Pangwaun">Pangwaun</option><option value="Tangyan">Tangyan</option><option value="Hsihseng">Hsihseng</option><option value="Kunhing">Kunhing</option><option value="Kyethi">Kyethi</option><option value="Laihka">Laihka</option><option value="Langkho">Langkho</option><option value="Lawksawk">Lawksawk</option><option value="Mawkmai">Mawkmai</option><option value="Monghsu">Monghsu</option><option value="Mongkaung">Mongkaung</option><option value="Mongnai">Mongnai</option><option value="Mongpan">Mongpan</option><option value="Nansang">Nansang</option><option value="Pekon">Pekon</option><option value="Ywangan">Ywangan</option>');
            
            }else if(val == "Kayin"){
            	$("#township").html('<option value="HpaAn">Hpa-An</option>option value="Kawkareik">Kawkareik</option><option value="Myawaddy">Myawaddy</option><option value="Thandaung">Thandaung</option><option value="Hlaingbwe">Hlaingbwe</option><option value="Hpapun">Hpapun</option><option value="KyainSeikgyi">Kyain Seikgyi</option>');
            
            }else if(val == "Mon"){
            	$("#township").html('<option value="Kyaikto">Kyaikto</option><option value="Mawlamyine">Mawlamyine</option><option value="Thaton">Thaton</option><option value="Bilin">Bilin</option><option value="Chaungzon">Chaungzon</option><option value="Kyaikmaraw">Kyaikmaraw</option><option value="Mudon">Mudon</option><option value="Paung">Paung</option><option value="Thanbyuzayat">Thanbyuzayat</option><option value="Ye">Ye</option>');
            
            }else if(val == "Rakhine"){
            	$("#township").html('<option value="Sittwe">Sittwe</option><option value="Thandwe">Thandwe</option><option value="Toungup">Toungup</option><option value="Ann">Ann</option><option value="Buthidaung">Buthidaung</option><option value="Gwa">Gwa</option><option value="Kyaukpyu">Kyaukpyu</option><option value="Kyauktaw">Kyauktaw</option><option value="Maungdaw">Maungdaw</option><option value="Minbya">Minbya</option><option value="MraukU">Mrauk-U</option><option value="Munaung">Munaung</option><option value="Myebon">Myebon</option><option value="Pauktaw">Pauktaw</option><option value="Ponnagyun">Ponnagyun</option><option value="Ramree">Ramree</option><option value="Rathedaung">Rathedaung</option>');
            
            }else if(val == "Chin"){
            	$("#township").html('<option value="Hakha">Hakha</option><option value="Mindat">Mindat</option><option value="Falam">Falam</option><option value="Htantlang">Htantlang</option><option value="Kanpetlet">Kanpetlet</option><option value="Madupi">Madupi</option><option value="Paletwa">Paletwa</option><option value="Tiddim">Tiddim</option><option value="Tonzang">Tonzang</option>');
            
            }else if(val == "Kachin"){
            	$("#township").html('<option value="Myitkyina">Myitkyina</option><option value="PutaO">Puta-O</option><option value="Bhamo">Bhamo</option><option value="Hpakan">Hpakan</option><option value="Mogaung">Mogaung</option><option value="Mohnyin">Mohnyin</option><option value="Momauk">Momauk</option><option value="Shwegu">Shwegu</option><option value="Injangyang">Injangyang</option><option value="Kawnglanghpu">Kawnglanghpu</option><option value="Machanbaw">Machanbaw</option><option value="Mansi">Mansi</option><option value="Nogmung">Nogmung</option><option value="Sumprabum">Sumprabum</option><option value="Tanai">Tanai</option><option value="Tsawlaw">Tsawlaw</option><option value="Waingmaw">Waingmaw</option>');
            
            }else if(val == "Kayah"){
            	$("#township").html('<option value="Loikaw">Loikaw</option><option value="Bawlakhe">Bawlakhe</option><option value="Demoso">Demoso</option><option value="Hpasawng">Hpasawng</option><option value="Hpruso">Hpruso</option><option value="Mese">Mese</option><option value="Shadaw">Shadaw</option>');
            }
        })
    })
</script>