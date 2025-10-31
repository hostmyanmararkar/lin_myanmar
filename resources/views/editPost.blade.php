@extends('layout/master')

@section('title', 'Edit Post')

@section('content')

<div class="container mt-5" align="center" style="padding: 3%; border-radius: 4%; background: #fafafa;">
	<div class="col-md-8 col-md-offset-2" align="left">
		<h2>Edit Your Post</h2>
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
			{{-- @foreach($specificData as $specificData) --}}
			<div class="form-group mt-4" align="left">
				<label for="title">Advertisment Title</label>
				<input type="text" class="form-control" name="title" placeholder="Enter Advertisment Title" value="{{$specificData->title}}">
			</div>

			<div class="form-group mt-4" align="left">
				<label for="contractType">Contract Type</label>
				<select class="form-control w-100" name="contractType" style="padding: 5px;">
					<option value="Sell" {{$specificData->contract_type == 'Sell' ? 'selected' : ''}}>Sell</option>
					<option value="Rent" {{$specificData->contract_type == 'Rent' ? 'selected' : ''}}>Rent</option>
				</select>
			</div>

			<div class="form-group mt-4" align="left">
				<label for="type">Type</label>
				<select id="selectHL" class="form-control w-100" name="type" style="padding: 5px;">
					@foreach ($property_types as $type)
					<option value="{{$type}}" {{$specificData->type == $type ? 'selected' : ''}}>{{$type}}</option>
					@endforeach
				</select>
			</div>

			<div id="checkboxHL" class="form-check form-check-inline row">
				@if (isset($specificData->hol))
				@php
				$specialType = unserialize($specificData->hol);
				if ($specialType == Null) {
				$specialType = [];
				}
				@endphp

				<div class="housechecks checkboxes col-sm-12">
					<input class="form-check-input" type="checkbox" name="checkboxH[]" @if(in_array('HouseOnMainRoad', $specialType)) checked @endif
						id="homr" value="HouseOnMainRoad">
					<label class="form-check-label" for="homr">House On Main Road</label>

					<input class="form-check-input" type="checkbox" name="checkboxH[]" @if(in_array('ForOffice', $specialType)) checked @endif
						id="hoffice" value="ForOffice">
					<label class="form-check-label" for="hoffice">For Office</label>

					<input class="form-check-input" type="checkbox" name="checkboxH[]" @if(in_array('ForRestaurant', $specialType)) checked @endif
						id="hres" value="ForRestaurant">
					<label class="form-check-label" for="hres">For Restaurant</label>
				</div>

				<div class="landchecks checkboxes col-sm-12">
					<input class="form-check-input" type="checkbox" name="checkboxL[]" @if(in_array('LandOnMainRoad', $specialType)) checked @endif
						id="inlineCheckbox1" value="LandOnMainRoad">
					<label class="form-check-label" for="inlineCheckbox1">Land On Main Road</label>

					<input class="form-check-input" type="checkbox" name="checkboxL[]" @if(in_array('ForlandOffice', $specialType)) checked @endif
						id="inlineCheckbox2" value="ForlandOffice ">
					<label class="form-check-label" for="inlineCheckbox2">For Office</label>

					<input class="form-check-input" type="checkbox" name="checkboxL[]" @if(in_array('ForBOT', $specialType)) checked @endif
						id="inlineCheckbox3" value="ForBOT">
					<label class="form-check-label" for="inlineCheckbox3">For BOT</label>

					<input class="form-check-input" type="checkbox" name="checkboxL[]" @if(in_array('ForlandRestaurant', $specialType)) checked @endif
						id="inlineCheckbox4" value="ForlandRestaurant">
					<label class="form-check-label" for="inlineCheckbox4">For Restaurant</label>
				</div>

				@else
				<div class="housechecks checkboxes col-sm-12">
					<input class="form-check-input" type="checkbox" name="checkboxH[]" id="homr" value="HouseOnMainRoad">
					<label class="form-check-label" for="homr">House On Main Road</label>

					<input class="form-check-input" type="checkbox" name="checkboxH[]" id="hoffice" value="ForOffice">
					<label class="form-check-label" for="hoffice">For Office</label>

					<input class="form-check-input" type="checkbox" name="checkboxH[]" id="hres" value="ForRestaurant">
					<label class="form-check-label" for="hres">For Restaurant</label>
				</div>

				<div class="landchecks checkboxes col-sm-12">
					<input class="form-check-input" type="checkbox" name="checkboxL[]" id="inlineCheckbox1" value="LandOnMainRoad">
					<label class="form-check-label" for="inlineCheckbox1">Land On Main Road</label>

					<input class="form-check-input" type="checkbox" name="checkboxL[]" id="inlineCheckbox2" value="ForlandOffice ">
					<label class="form-check-label" for="inlineCheckbox2">For Office</label>

					<input class="form-check-input" type="checkbox" name="checkboxL[]" id="inlineCheckbox3" value="ForBOT">
					<label class="form-check-label" for="inlineCheckbox3">For BOT</label>

					<input class="form-check-input" type="checkbox" name="checkboxL[]" id="inlineCheckbox4" value="ForlandRestaurant">
					<label class="form-check-label" for="inlineCheckbox4">For Restaurant</label>
				</div>

				@endif
			</div>

			<div class="form-group mt-4" align="left">
				<label for="price">Price Kyats(Lakh)</label>
				<input type="number" step="any" class="form-control" name="price"
					placeholder="Example, 1 means 1 Lakh, 3 means 3 Lakh, 500 means 500 Lakh, 700 means 700 Lakh." value="{{$specificData->price}}">
			</div>

			<div class="form-group mt-4" align="left">
				<label for="bedroom">Bedroom</label>
				<input type="number" class="form-control" name="bedroom" placeholder="Enter the numbers of bedroom"
					value="{{$specificData->bedroom}}">
			</div>

			<div class="form-group mt-4" align="left">
				<label for="bathroom">Bathroom</label>
				<input type="number" class="form-control" name="bathroom" placeholder="Enter the numbers of bathroom"
					value="{{$specificData->bathroom}}">
			</div>

			<div class="form-group mt-4" align="left">
				<label for="region">Region, State</label>
				<select id="region" class="form-control w-100" name="region" style="padding: 5px;">
					<option value="">Choose Region ...</option>
					<option value="Yangon" {{$specificData->region == "Yangon" ? "Selected" : ""}}>Yangon</option>
					<option value="Mandalay" {{$specificData->region == "Mandalay" ? "Selected" : ""}}>Mandalay</option>
					<option value="Bago" {{$specificData->region == "Bago" ? "Selected" : ""}}>Bago</option>
					<option value="Ayeyarwady" {{$specificData->region == "Ayeyarwady" ? "Selected" : ""}}>Ayeyarwady</option>
					<option value="Magway" {{$specificData->region == "Magway" ? "Selected" : ""}}>Magway</option>
					<option value="Sagaing" {{$specificData->region == "Sagaing" ? "Selected" : ""}}>Sagaing</option>
					<option value="Tanintharyi" {{$specificData->region == "Tanintharyi" ? "Selected" : ""}}>Tanintharyi</option>
					<option value="Shan" {{$specificData->region == "Shan" ? "Selected" : ""}}>Shan</option>
					<option value="Kayin" {{$specificData->region == "Kayin" ? "Selected" : ""}}>Kayin</option>
					<option value="Mon" {{$specificData->region == "Mon" ? "Selected" : ""}}>Mon</option>
					<option value="Rakhine" {{$specificData->region == "Rakhine" ? "Selected" : ""}}>Rakhine</option>
					<option value="Chin" {{$specificData->region == "Chin" ? "Selected" : ""}}>Chin</option>
					<option value="Kachin" {{$specificData->region == "Kachin" ? "Selected" : ""}}>Kachin</option>
					<option value="Kayah" {{$specificData->region == "Kayah" ? "Selected" : ""}}>Kayah</option>
				</select>
			</div>

			<div class="form-group mt-4" align="left">
				<label for="township">Township</label>
				<select id="township" class="form-control w-100" name="township" style="padding: 5px;">
					<!-- Yangon Region (44) -->
					<option value="">Choose Township ...</option>
					<option value="Lanmadaw" {{$specificData->township == "Lanmadaw" ? "Selected" : ""}}>Lanmadaw</option>
					<option value="Latha" {{$specificData->township == "Latha" ? "Selected" : ""}}>Latha</option>
					<option value="Kyauktada" {{$specificData->township == "Kyauktada" ? "Selected" : ""}}>Kyauktada</option>
					<option value="Pabedan" {{$specificData->township == "Pabedan" ? "Selected" : ""}}>Pabedan</option>
					<option value="Pazundaung" {{$specificData->township == "Pazundaung" ? "Selected" : ""}}>Pazundaung</option>
					<option value="Ahlone" {{$specificData->township == "Ahlone" ? "Selected" : ""}}>Ahlone</option>
					<option value="Kyeemyindaing" {{$specificData->township == "Kyeemyindaing" ? "Selected" : ""}}>Kyeemyindaing</option>
					<option value="Sanchaung" {{$specificData->township == "Sanchaung" ? "Selected" : ""}}>Sanchaung</option>
					<option value="Bahan" {{$specificData->township == "Bahan" ? "Selected" : ""}}>Bahan</option>
					<option value="Botahtaung" {{$specificData->township == "Botahtaung" ? "Selected" : ""}}>Botahtaung</option>
					<option value="Mingalartaungnyunt" {{$specificData->township == "Mingalartaungnyunt" ? "Selected" : ""}}>Mingalartaungnyunt
					</option>
					<option value="Tamwe" {{$specificData->township == "Tamwe" ? "Selected" : ""}}>Tamwe</option>
					<option value="Yankin" {{$specificData->township == "Yankin" ? "Selected" : ""}}>Yankin</option>
					<option value="Dagon" {{$specificData->township == "Dagon" ? "Selected" : ""}}>Dagon</option>
					<option value="DagonEast" {{$specificData->township == "DagonEast" ? "Selected" : ""}}>Dagon Myothit (East)</option>
					<option value="DagonNorth" {{$specificData->township == "DagonNorth" ? "Selected" : ""}}>Dagon Myothit (North)</option>
					<option value="DagonSouth" {{$specificData->township == "DagonSouth" ? "Selected" : ""}}>Dagon Myothit (South)</option>
					<option value="DagonSeik" {{$specificData->township == "DagonSeik" ? "Selected" : ""}}>Dagon Myothit (Seikkan)</option>
					<option value="Kamaryut" {{$specificData->township == "Kamaryut" ? "Selected" : ""}}>Kamaryut</option>
					<option value="Insein" {{$specificData->township == "Insein" ? "Selected" : ""}}>Insein</option>
					<option value="Hlaing" {{$specificData->township == "Hlaing" ? "Selected" : ""}}>Hlaing</option>
					<option value="Hlaingtharyar" {{$specificData->township == "Hlaingtharyar" ? "Selected" : ""}}>Hlaingtharyar</option>
					<option value="Mayangon" {{$specificData->township == "Mayangon" ? "Selected" : ""}}>Mayangon</option>
					<option value="Mingaladon" {{$specificData->township == "Mingaladon" ? "Selected" : ""}}>Mingaladon</option>
					<option value="NorthOkkalapa" {{$specificData->township == "NorthOkkalapa" ? "Selected" : ""}}>North Okkalapa</option>
					<option value="SouthOkkalapa" {{$specificData->township == "SouthOkkalapa" ? "Selected" : ""}}>South Okkalapa</option>
					<option value="Thingangyun" {{$specificData->township == "Thingangyun" ? "Selected" : ""}}>Thingangyun</option>
					<option value="Thaketa" {{$specificData->township == "Thaketa" ? "Selected" : ""}}>Thaketa</option>
					<option value="Thanlyin" {{$specificData->township == "Thanlyin" ? "Selected" : ""}}>Thanlyin</option>
					<option value="Dala" {{$specificData->township == "Dala" ? "Selected" : ""}}>Dala</option>
					<option value="Dawbon" {{$specificData->township == "Dawbon" ? "Selected" : ""}}>Dawbon</option>
					<option value="Hmawbi" {{$specificData->township == "Hmawbi" ? "Selected" : ""}}>Hmawbi</option>
					<option value="Hlegu" {{$specificData->township == "Hlegu" ? "Selected" : ""}}>Hlegu</option>
					<option value="Htantabin" {{$specificData->township == "Htantabin" ? "Selected" : ""}}>Htantabin</option>
					<option value="Kawhmu" {{$specificData->township == "Kawhmu" ? "Selected" : ""}}>Kawhmu</option>
					<option value="Kayan" {{$specificData->township == "Kayan" ? "Selected" : ""}}>Kayan</option>
					<option value="Kungyangon" {{$specificData->township == "Kungyangon" ? "Selected" : ""}}>Kungyangon</option>
					<option value="Shwepyithar" {{$specificData->township == "Shwepyithar" ? "Selected" : ""}}>Shwepyithar</option>
					<option value="Taikkyi" {{$specificData->township == "Taikkyi" ? "Selected" : ""}}>Taikkyi</option>
					<option value="Thongwa" {{$specificData->township == "Thongwa" ? "Selected" : ""}}>Thongwa</option>
					<option value="Twantay" {{$specificData->township == "Twantay" ? "Selected" : ""}}>Twantay</option>
					<option value="Kyauktan" {{$specificData->township == "Kyauktan" ? "Selected" : ""}}>Kyauktan</option>
					<option value="Seikgyikanaungto" {{$specificData->township == "Seikgyikanaungto" ? "Selected" : ""}}>Seikgyikanaungto</option>
					<option value="PalaeMyothit" {{$specificData->township == "PalaeMyothit" ? "Selected" : ""}}>Palae Myothit</option>


					<!-- Mandalay Region (36) -->
					<option value="AungMyayTharZan" {{$specificData->township == "AungMyayTharZan" ? "Selected" : ""}}>Aung Myay Thar Zan</option>
					<option value="ChanAyeTharZan" {{$specificData->township == "ChanAyeTharZan" ? "Selected" : ""}}>Chan Aye Thar Zan</option>
					<option value="MaharAungMyay" {{$specificData->township == "MaharAungMyay" ? "Selected" : ""}}>Mahar Aung Myay</option>
					<option value="ChanMyaTharSi" {{$specificData->township == "ChanMyaTharSi" ? "Selected" : ""}}>Chan Mya Thar Si</option>
					<option value="PyiGyiTanKon" {{$specificData->township == "PyiGyiTanKon" ? "Selected" : ""}}>Pyi Gyi Tan Kon</option>
					<option value="Amarapura" {{$specificData->township == "Amarapura" ? "Selected" : ""}}>Amarapura</option>
					<option value="PaTheinGyi" {{$specificData->township == "PaTheinGyi" ? "Selected" : ""}}>Pa Thein Gyi</option>
					<option value="NayPyiTaw" {{$specificData->township == "NayPyiTaw" ? "Selected" : ""}}>Nay Pyi Taw</option>
					<option value="Pyinmana" {{$specificData->township == "Pyinmana" ? "Selected" : ""}}>Pyinmana</option>
					<option value="Tatkon" {{$specificData->township == "Tatkon" ? "Selected" : ""}}>Tatkon</option>
					<option value="Lewe" {{$specificData->township == "Lewe" ? "Selected" : ""}}>Lewe</option>
					<option value="Dekkhinathiri" {{$specificData->township == "Dekkhinathiri" ? "Selected" : ""}}>Dekkhinathiri</option>
					<option value="Ottarathiri" {{$specificData->township == "Ottarathiri" ? "Selected" : ""}}>Ottarathiri</option>
					<option value="Pobbathiri" {{$specificData->township == "Pobbathiri" ? "Selected" : ""}}>Pobbathiri</option>
					<option value="Zabuthiri" {{$specificData->township == "Zabuthiri" ? "Selected" : ""}}>Zabuthiri</option>
					<option value="Zeyathiri" {{$specificData->township == "Zeyathiri" ? "Selected" : ""}}>Zeyathiri</option>
					<option value="PyinOoLwin" {{$specificData->township == "PyinOoLwin" ? "Selected" : ""}}>Pyin Oo Lwin</option>
					<option value="Madaya" {{$specificData->township == "Madaya" ? "Selected" : ""}}>Madaya</option>
					<option value="Singu" {{$specificData->township == "Singu" ? "Selected" : ""}}>Singu</option>
					<option value="Thabeikkyin" {{$specificData->township == "Thabeikkyin" ? "Selected" : ""}}>Thabeikkyin</option>
					<option value="Mogok" {{$specificData->township == "Mogok" ? "Selected" : ""}}>Mogok</option>
					<option value="Kyaukpadaung" {{$specificData->township == "Kyaukpadaung" ? "Selected" : ""}}>Kyaukpadaung</option>
					<option value="Kyaukse" {{$specificData->township == "Kyaukse" ? "Selected" : ""}}>Kyaukse</option>
					<option value="Sintgaing" {{$specificData->township == "Sintgaing" ? "Selected" : ""}}>Sintgaing</option>
					<option value="Myittha" {{$specificData->township == "Myittha" ? "Selected" : ""}}>Myittha</option>
					<option value="TadaU" {{$specificData->township == "TadaU" ? "Selected" : ""}}>Tada-U</option>
					<option value="Myingyan" {{$specificData->township == "Myingyan" ? "Selected" : ""}}>Myingyan</option>
					<option value="Thaungtha" {{$specificData->township == "Thaungtha" ? "Selected" : ""}}>Thaungtha</option>
					<option value="Natogyi" {{$specificData->township == "Natogyi" ? "Selected" : ""}}>Natogyi</option>
					<option value="Nyaung- {{$specificData->township == " Nyaung" ? "Selected" : "" }}U">Nyaung-U</option>
					<option value="Meiktila" {{$specificData->township == "Meiktila" ? "Selected" : ""}}>Meiktila</option>
					<option value="Mahlaing" {{$specificData->township == "Mahlaing" ? "Selected" : ""}}>Mahlaing</option>
					<option value="Thazi" {{$specificData->township == "Thazi" ? "Selected" : ""}}>Thazi</option>
					<option value="Wundwin" {{$specificData->township == "Wundwin" ? "Selected" : ""}}>Wundwin</option>
					<option value="Pyawbwe" {{$specificData->township == "Pyawbwe" ? "Selected" : ""}}>Pyawbwe</option>
					<option value="Yamethin" {{$specificData->township == "Yamethin" ? "Selected" : ""}}>Yamethin</option>

					<!-- Bago Region (29) -->
					<option value="Bago" {{$specificData->township == "Bago" ? "Selected" : ""}}>Bago</option>
					<option value="DaikU" {{$specificData->township == "DaikU" ? "Selected" : ""}}>Daik-U</option>
					<option value="Kawa" {{$specificData->township == "Kawa" ? "Selected" : ""}}>Kawa</option>
					<option value="Thanatpin" {{$specificData->township == "Thanatpin" ? "Selected" : ""}}>Thanatpin</option>
					<option value="Waw" {{$specificData->township == "Waw" ? "Selected" : ""}}>Waw</option>
					<option value="Nyaunglebin" {{$specificData->township == "Nyaunglebin" ? "Selected" : ""}}>Nyaunglebin</option>
					<option value="Shwegyin" {{$specificData->township == "Shwegyin" ? "Selected" : ""}}>Shwegyin</option>
					<option value="Pyay" {{$specificData->township == "Pyay" ? "Selected" : ""}}>Pyay</option>
					<option value="Paukkaung" {{$specificData->township == "Paukkaung" ? "Selected" : ""}}>Paukkaung</option>
					<option value="Thegon" {{$specificData->township == "Thegon" ? "Selected" : ""}}>Thegon</option>
					<option value="Shwedaung" {{$specificData->township == "Shwedaung" ? "Selected" : ""}}>Shwedaung</option>
					<option value="Padaung" {{$specificData->township == "Padaung" ? "Selected" : ""}}>Padaung</option>
					<option value="Paungde" {{$specificData->township == "Paungde" ? "Selected" : ""}}>Paungde</option>
					<option value="Nattalin" {{$specificData->township == "Nattalin" ? "Selected" : ""}}>Nattalin</option>
					<option value="Zigon" {{$specificData->township == "Zigon" ? "Selected" : ""}}>Zigon</option>
					<option value="Tharrawaddy" {{$specificData->township == "Tharrawaddy" ? "Selected" : ""}}>Tharrawaddy</option>
					<option value="Gyobingauk" {{$specificData->township == "Gyobingauk" ? "Selected" : ""}}>Gyobingauk</option>
					<option value="Letpadan" {{$specificData->township == "Letpadan" ? "Selected" : ""}}>Letpadan</option>
					<option value="Minhla" {{$specificData->township == "Minhla" ? "Selected" : ""}}>Minhla</option>
					<option value="Monyo" {{$specificData->township == "Monyo" ? "Selected" : ""}}>Monyo</option>
					<option value="Okpho" {{$specificData->township == "Okpho" ? "Selected" : ""}}>Okpho</option>
					<option value="Taungoo" {{$specificData->township == "Taungoo" ? "Selected" : ""}}>Taungoo</option>
					<option value="Oktwin" {{$specificData->township == "Oktwin" ? "Selected" : ""}}>Oktwin</option>
					<option value="Tantabin" {{$specificData->township == "Tantabin" ? "Selected" : ""}}>Tantabin</option>
					<option value="Yedashe" {{$specificData->township == "Yedashe" ? "Selected" : ""}}>Yedashe</option>
					<option value="Pyu" {{$specificData->township == "Pyu" ? "Selected" : ""}}>Pyu</option>
					<option value="Kyauktaga" {{$specificData->township == "Kyauktaga" ? "Selected" : ""}}>Kyauktaga</option>
					<option value="Kyaukkyi" {{$specificData->township == "Kyaukkyi" ? "Selected" : ""}}>Kyaukkyi</option>
					<option value="HpaYarGyi" {{$specificData->township == "HpaYarGyi" ? "Selected" : ""}}>Hpa Yar Gyi</option>

					<!-- Ayeyarwady Region (25) -->
					<option value="Bogale" {{$specificData->township == "Bogale" ? "Selected" : ""}}>Bogale</option>
					<option value="Danubyu" {{$specificData->township == "Danubyu" ? "Selected" : ""}}>Danubyu</option>
					<option value="Einme" {{$specificData->township == "Einme" ? "Selected" : ""}}>Einme</option>
					<option value="Hinthada" {{$specificData->township == "Hinthada" ? "Selected" : ""}}>Hinthada</option>
					<option value="Ingapu" {{$specificData->township == "Ingapu" ? "Selected" : ""}}>Ingapu</option>
					<option value="Kangyidaunt" {{$specificData->township == "Kangyidaunt" ? "Selected" : ""}}>Kangyidaunt</option>
					<option value="Kyaiklat" {{$specificData->township == "Kyaiklat" ? "Selected" : ""}}>Kyaiklat</option>
					<option value="Kyangin" {{$specificData->township == "Kyangin" ? "Selected" : ""}}>Kyangin</option>
					<option value="Kyaunggon" {{$specificData->township == "Kyaunggon" ? "Selected" : ""}}>Kyaunggon</option>
					<option value="Kyonpyaw" {{$specificData->township == "Kyonpyaw" ? "Selected" : ""}}>Kyonpyaw</option>
					<option value="Labutta" {{$specificData->township == "Labutta" ? "Selected" : ""}}>Labutta</option>
					<option value="Lemyethna" {{$specificData->township == "Lemyethna" ? "Selected" : ""}}>Lemyethna</option>
					<option value="Maubin" {{$specificData->township == "Maubin" ? "Selected" : ""}}>Maubin</option>
					<option value="Mawlamyinegyun" {{$specificData->township == "Mawlamyinegyun" ? "Selected" : ""}}>Mawlamyinegyun</option>
					<option value="Myanaung" {{$specificData->township == "Myanaung" ? "Selected" : ""}}>Myanaung</option>
					<option value="Myaungmya" {{$specificData->township == "Myaungmya" ? "Selected" : ""}}>Myaungmya</option>
					<option value="Ngapudaw" {{$specificData->township == "Ngapudaw" ? "Selected" : ""}}>Ngapudaw</option>
					<option value="Nyaungdon" {{$specificData->township == "Nyaungdon" ? "Selected" : ""}}>Nyaungdon</option>
					<option value="Pantanaw" {{$specificData->township == "Pantanaw" ? "Selected" : ""}}>Pantanaw</option>
					<option value="Pathein" {{$specificData->township == "Pathein" ? "Selected" : ""}}>Pathein</option>
					<option value="Pyapon" {{$specificData->township == "Pyapon" ? "Selected" : ""}}>Pyapon</option>
					<option value="Thabaung" {{$specificData->township == "Thabaung" ? "Selected" : ""}}>Thabaung</option>
					<option value="Wakema" {{$specificData->township == "Wakema" ? "Selected" : ""}}>Wakema</option>
					<option value="Yegyi" {{$specificData->township == "Yegyi" ? "Selected" : ""}}>Yegyi</option>
					<option value="Zalun" {{$specificData->township == "Zalun" ? "Selected" : ""}}>Zalun</option>

					<!-- Magway Region (25)  -->
					<option value="Aunglan" {{$specificData->township == "Aunglan" ? "Selected" : ""}}>Aunglan</option>
					<option value="Chauk" {{$specificData->township == "Chauk" ? "Selected" : ""}}>Chauk</option>
					<option value="Gangaw" {{$specificData->township == "Gangaw" ? "Selected" : ""}}>Gangaw</option>
					<option value="Kamma" {{$specificData->township == "Kamma" ? "Selected" : ""}}>Kamma</option>
					<option value="Magway" {{$specificData->township == "Magway" ? "Selected" : ""}}>Magway</option>
					<option value="Minbu" {{$specificData->township == "Minbu" ? "Selected" : ""}}>Minbu</option>
					<option value="Mindon" {{$specificData->township == "Mindon" ? "Selected" : ""}}>Mindon</option>
					<option value="Minhla" {{$specificData->township == "Minhla" ? "Selected" : ""}}>Minhla</option>
					<option value="Myaing" {{$specificData->township == "Myaing" ? "Selected" : ""}}>Myaing</option>
					<option value="Myothit" {{$specificData->township == "Myothit" ? "Selected" : ""}}>Myothit</option>
					<option value="Natmauk" {{$specificData->township == "Natmauk" ? "Selected" : ""}}>Natmauk</option>
					<option value="Ngape" {{$specificData->township == "Ngape" ? "Selected" : ""}}>Ngape</option>
					<option value="Pakokku" {{$specificData->township == "Pakokku" ? "Selected" : ""}}>Pakokku</option>
					<option value="Pauk" {{$specificData->township == "Pauk" ? "Selected" : ""}}>Pauk</option>
					<option value="Pwintbyu" {{$specificData->township == "Pwintbyu" ? "Selected" : ""}}>Pwintbyu</option>
					<option value="Salin" {{$specificData->township == "Salin" ? "Selected" : ""}}>Salin</option>
					<option value="Saw" {{$specificData->township == "Saw" ? "Selected" : ""}}>Saw</option>
					<option value="Seikphyu" {{$specificData->township == "Seikphyu" ? "Selected" : ""}}>Seikphyu</option>
					<option value="Sidoktaya" {{$specificData->township == "Sidoktaya" ? "Selected" : ""}}>Sidoktaya</option>
					<option value="Sinbaungwe" {{$specificData->township == "Sinbaungwe" ? "Selected" : ""}}>Sinbaungwe</option>
					<option value="Taungdwingyi" {{$specificData->township == "Taungdwingyi" ? "Selected" : ""}}>Taungdwingyi</option>
					<option value="Thayet" {{$specificData->township == "Thayet" ? "Selected" : ""}}>Thayet</option>
					<option value="Tilin" {{$specificData->township == "Tilin" ? "Selected" : ""}}>Tilin</option>
					<option value="Yenangyaung" {{$specificData->township == "Yenangyaung" ? "Selected" : ""}}>Yenangyaung</option>
					<option value="Yesagyo" {{$specificData->township == "Yesagyo" ? "Selected" : ""}}>Yesagyo</option>

					<!-- Sagaing Region (36) -->
					<option value="Sagaing" {{$specificData->township == "Sagaing" ? "Selected" : ""}}>Sagaing</option>
					<option value="Monywa" {{$specificData->township == "Monywa" ? "Selected" : ""}}>Monywa</option>
					<option value="Shwebo" {{$specificData->township == "Shwebo" ? "Selected" : ""}}>Shwebo</option>
					<option value="Tabayin" {{$specificData->township == "Tabayin" ? "Selected" : ""}}>Tabayin</option>
					<option value="Katha" {{$specificData->township == "Katha" ? "Selected" : ""}}>Katha</option>
					<option value="Ayadaw" {{$specificData->township == "Ayadaw" ? "Selected" : ""}}>Ayadaw</option>
					<option value="Banmauk" {{$specificData->township == "Banmauk" ? "Selected" : ""}}>Banmauk</option>
					<option value="Budalin" {{$specificData->township == "Budalin" ? "Selected" : ""}}>Budalin</option>
					<option value="ChaungU" {{$specificData->township == "ChaungU" ? "Selected" : ""}}>Chaung-U</option>
					<option value="Hkamti" {{$specificData->township == "Hkamti" ? "Selected" : ""}}>Hkamti</option>
					<option value="Homalin" {{$specificData->township == "Homalin" ? "Selected" : ""}}>Homalin</option>
					<option value="Indaw" {{$specificData->township == "Indaw" ? "Selected" : ""}}>Indaw</option>
					<option value="Kale" {{$specificData->township == "Kale" ? "Selected" : ""}}>Kale</option>
					<option value="Kalewa" {{$specificData->township == "Kalewa" ? "Selected" : ""}}>Kalewa</option>
					<option value="kanbalu" {{$specificData->township == "kanbalu" ? "Selected" : ""}}>kanbalu</option>
					<option value="Kani" {{$specificData->township == "Kani" ? "Selected" : ""}}>Kani</option>
					<option value="Kawlin" {{$specificData->township == "Kawlin" ? "Selected" : ""}}>Kawlin</option>
					<option value="KhinU" {{$specificData->township == "KhinU" ? "Selected" : ""}}>Khin-U</option>
					<option value="Kyunhla" {{$specificData->township == "Kyunhla" ? "Selected" : ""}}>Kyunhla</option>
					<option value="Lahe" {{$specificData->township == "Lahe" ? "Selected" : ""}}>Lahe</option>
					<option value="Mawlaik" {{$specificData->township == "Mawlaik" ? "Selected" : ""}}>Mawlaik</option>
					<option value="Mingin" {{$specificData->township == "Mingin" ? "Selected" : ""}}>Mingin</option>
					<option value="Myaung" {{$specificData->township == "Myaung" ? "Selected" : ""}}>Myaung</option>
					<option value="Myinmu" {{$specificData->township == "Myinmu" ? "Selected" : ""}}>Myinmu</option>
					<option value="Nanyun" {{$specificData->township == "Nanyun" ? "Selected" : ""}}>Nanyun</option>
					<option value="Pale" {{$specificData->township == "Pale" ? "Selected" : ""}}>Pale</option>
					<option value="Paungbyin" {{$specificData->township == "Paungbyin" ? "Selected" : ""}}>Paungbyin</option>
					<option value="Pinlebu" {{$specificData->township == "Pinlebu" ? "Selected" : ""}}>Pinlebu</option>
					<option value="Salingyi" {{$specificData->township == "Salingyi" ? "Selected" : ""}}>Salingyi</option>
					<option value="Tamu" {{$specificData->township == "Tamu" ? "Selected" : ""}}>Tamu</option>
					<option value="Taze" {{$specificData->township == "Taze" ? "Selected" : ""}}>Taze</option>
					<option value="Tigyaing" {{$specificData->township == "Tigyaing" ? "Selected" : ""}}>Tigyaing</option>
					<option value="Wetlet" {{$specificData->township == "Wetlet" ? "Selected" : ""}}>Wetlet</option>
					<option value="Wuntho" {{$specificData->township == "Wuntho" ? "Selected" : ""}}>Wuntho</option>
					<option value="YeU" {{$specificData->township == "YeU" ? "Selected" : ""}}>Ye-U</option>
					<option value="Yinmabin" {{$specificData->township == "Yinmabin" ? "Selected" : ""}}>Yinmabin</option>

					<!-- Tanintharyi Region (9) -->
					<option value="Dawei" {{$specificData->township == "Dawei" ? "Selected" : ""}}>Dawei</option>
					<option value="Kawthoung" {{$specificData->township == "Kawthoung" ? "Selected" : ""}}>Kawthoung</option>
					<option value="Myeik" {{$specificData->township == "Myeik" ? "Selected" : ""}}>Myeik</option>
					<option value="Bokpyin" {{$specificData->township == "Bokpyin" ? "Selected" : ""}}>Bokpyin</option>
					<option value="Kyunsu" {{$specificData->township == "Kyunsu" ? "Selected" : ""}}>Kyunsu</option>
					<option value="Palaw" {{$specificData->township == "Palaw" ? "Selected" : ""}}>Palaw</option>
					<option value="Tanintharyi" {{$specificData->township == "Tanintharyi" ? "Selected" : ""}}>Tanintharyi</option>
					<option value="Thayetchaung" {{$specificData->township == "Thayetchaung" ? "Selected" : ""}}>Thayetchaung</option>
					<option value="Yebyu" {{$specificData->township == "Yebyu" ? "Selected" : ""}}>Yebyu</option>

					<!-- Shan State (53) -->
					<option value="Taunggyi" {{$specificData->township == "Taunggyi" ? "Selected" : ""}}>Taunggyi</option>
					<option value="Kengtung" {{$specificData->township == "Kengtung" ? "Selected" : ""}}>Kengtung</option>
					<option value="Tachileik" {{$specificData->township == "Tachileik" ? "Selected" : ""}}>Tachileik</option>
					<option value="Hsipaw" {{$specificData->township == "Hsipaw" ? "Selected" : ""}}>Hsipaw</option>
					<option value="Kyuakme" {{$specificData->township == "Kyuakme" ? "Selected" : ""}}>Kyuakme</option>
					<option value="Lashio" {{$specificData->township == "Lashio" ? "Selected" : ""}}>Lashio</option>
					<option value="Muse" {{$specificData->township == "Muse" ? "Selected" : ""}}>Muse</option>
					<option value="Nawnghkio" {{$specificData->township == "Nawnghkio" ? "Selected" : ""}}>Nawnghkio</option>
					<option value="Hopong" {{$specificData->township == "Hopong" ? "Selected" : ""}}>Hopong</option>
					<option value="Kalaw" {{$specificData->township == "Kalaw" ? "Selected" : ""}}>Kalaw</option>
					<option value="Loilen" {{$specificData->township == "Loilen" ? "Selected" : ""}}>Loilen</option>
					<option value="Nyaungshwe" {{$specificData->township == "Nyaungshwe" ? "Selected" : ""}}>Nyaungshwe</option>
					<option value="Pindaya" {{$specificData->township == "Pindaya" ? "Selected" : ""}}>Pindaya</option>
					<option value="Pinlaung" {{$specificData->township == "Pinlaung" ? "Selected" : ""}}>Pinlaung</option>
					<option value="Matman" {{$specificData->township == "Matman" ? "Selected" : ""}}>Matman</option>
					<option value="Monghpyak" {{$specificData->township == "Monghpyak" ? "Selected" : ""}}>Monghpyak</option>
					<option value="Monghsat" {{$specificData->township == "Monghsat" ? "Selected" : ""}}>Monghsat</option>
					<option value="Mongkhet" {{$specificData->township == "Mongkhet" ? "Selected" : ""}}>Mongkhet</option>
					<option value="Mongla" {{$specificData->township == "Mongla" ? "Selected" : ""}}>Mongla</option>
					<option value="Mongping" {{$specificData->township == "Mongping" ? "Selected" : ""}}>Mongping</option>
					<option value="Mongton" {{$specificData->township == "Mongton" ? "Selected" : ""}}>Mongton</option>
					<option value="Mongyang" {{$specificData->township == "Mongyang" ? "Selected" : ""}}>Mongyang</option>
					<option value="Mongyawng" {{$specificData->township == "Mongyawng" ? "Selected" : ""}}>Mongyawng</option>
					<option value="Hopang" {{$specificData->township == "Hopang" ? "Selected" : ""}}>Hopang</option>
					<option value="Hseni" {{$specificData->township == "Hseni" ? "Selected" : ""}}>Hseni</option>
					<option value="Konkyan" {{$specificData->township == "Konkyan" ? "Selected" : ""}}>Konkyan</option>
					<option value="Kunlong" {{$specificData->township == "Kunlong" ? "Selected" : ""}}>Kunlong</option>
					<option value="Kutkai" {{$specificData->township == "Kutkai" ? "Selected" : ""}}>Kutkai</option>
					<option value="Laukkaing" {{$specificData->township == "Laukkaing" ? "Selected" : ""}}>Laukkaing</option>
					<option value="Mabein" {{$specificData->township == "Mabein" ? "Selected" : ""}}>Mabein</option>
					<option value="Mongmao" {{$specificData->township == "Mongmao" ? "Selected" : ""}}>Mongmao</option>
					<option value="Mongmit" {{$specificData->township == "Mongmit" ? "Selected" : ""}}>Mongmit</option>
					<option value="Mongyai" {{$specificData->township == "Mongyai" ? "Selected" : ""}}>Mongyai</option>
					<option value="Namhsan" {{$specificData->township == "Namhsan" ? "Selected" : ""}}>Namhsan</option>
					<option value="Namtu" {{$specificData->township == "Namtu" ? "Selected" : ""}}>Namtu</option>
					<option value="Nanhkan" {{$specificData->township == "Nanhkan" ? "Selected" : ""}}>Nanhkan</option>
					<option value="Pangsang" {{$specificData->township == "Pangsang" ? "Selected" : ""}}>Pangsang</option>
					<option value="Pangwaun" {{$specificData->township == "Pangwaun" ? "Selected" : ""}}>Pangwaun</option>
					<option value="Tangyan" {{$specificData->township == "Tangyan" ? "Selected" : ""}}>Tangyan</option>
					<option value="Hsihseng" {{$specificData->township == "Hsihseng" ? "Selected" : ""}}>Hsihseng</option>
					<option value="Kunhing" {{$specificData->township == "Kunhing" ? "Selected" : ""}}>Kunhing</option>
					<option value="Kyethi" {{$specificData->township == "Kyethi" ? "Selected" : ""}}>Kyethi</option>
					<option value="Laihka" {{$specificData->township == "Laihka" ? "Selected" : ""}}>Laihka</option>
					<option value="Langkho" {{$specificData->township == "Langkho" ? "Selected" : ""}}>Langkho</option>
					<option value="Lawksawk" {{$specificData->township == "Lawksawk" ? "Selected" : ""}}>Lawksawk</option>
					<option value="Mawkmai" {{$specificData->township == "Mawkmai" ? "Selected" : ""}}>Mawkmai</option>
					<option value="Monghsu" {{$specificData->township == "Monghsu" ? "Selected" : ""}}>Monghsu</option>
					<option value="Mongkaung" {{$specificData->township == "Mongkaung" ? "Selected" : ""}}>Mongkaung</option>
					<option value="Mongnai" {{$specificData->township == "Mongnai" ? "Selected" : ""}}>Mongnai</option>
					<option value="Mongpan" {{$specificData->township == "Mongpan" ? "Selected" : ""}}>Mongpan</option>
					<option value="Nansang" {{$specificData->township == "Nansang" ? "Selected" : ""}}>Nansang</option>
					<option value="Pekon" {{$specificData->township == "Pekon" ? "Selected" : ""}}>Pekon</option>
					<option value="Ywangan" {{$specificData->township == "Ywangan" ? "Selected" : ""}}>Ywangan</option>

					<!-- Kayin State (7) -->
					<option value="HpaAn" {{$specificData->township == "HpaAn" ? "Selected" : ""}}>Hpa-An</option>
					<option value="Kawkareik" {{$specificData->township == "Kawkareik" ? "Selected" : ""}}>Kawkareik</option>
					<option value="Myawaddy" {{$specificData->township == "Myawaddy" ? "Selected" : ""}}>Myawaddy</option>
					<option value="Thandaung" {{$specificData->township == "Thandaung" ? "Selected" : ""}}>Thandaung</option>
					<option value="Hlaingbwe" {{$specificData->township == "Hlaingbwe" ? "Selected" : ""}}>Hlaingbwe</option>
					<option value="Hpapun" {{$specificData->township == "Hpapun" ? "Selected" : ""}}>Hpapun</option>
					<option value="KyainSeikgyi" {{$specificData->township == "KyainSeikgyi" ? "Selected" : ""}}>Kyain Seikgyi</option>

					<!-- Mon State (10) -->
					<option value="Kyaikto" {{$specificData->township == "Kyaikto" ? "Selected" : ""}}>Kyaikto</option>
					<option value="Mawlamyine" {{$specificData->township == "Mawlamyine" ? "Selected" : ""}}>Mawlamyine</option>
					<option value="Thaton" {{$specificData->township == "Thaton" ? "Selected" : ""}}>Thaton</option>
					<option value="Bilin" {{$specificData->township == "Bilin" ? "Selected" : ""}}>Bilin</option>
					<option value="Chaungzon" {{$specificData->township == "Chaungzon" ? "Selected" : ""}}>Chaungzon</option>
					<option value="Kyaikmaraw" {{$specificData->township == "Kyaikmaraw" ? "Selected" : ""}}>Kyaikmaraw</option>
					<option value="Mudon" {{$specificData->township == "Mudon" ? "Selected" : ""}}>Mudon</option>
					<option value="Paung" {{$specificData->township == "Paung" ? "Selected" : ""}}>Paung</option>
					<option value="Thanbyuzayat" {{$specificData->township == "Thanbyuzayat" ? "Selected" : ""}}>Thanbyuzayat</option>
					<option value="Ye" {{$specificData->township == "Ye" ? "Selected" : ""}}>Ye</option>

					<!-- Rakhine State (17) -->
					<option value="Sittwe" {{$specificData->township == "Sittwe" ? "Selected" : ""}}>Sittwe</option>
					<option value="Thandwe" {{$specificData->township == "Thandwe" ? "Selected" : ""}}>Thandwe</option>
					<option value="Toungup" {{$specificData->township == "Toungup" ? "Selected" : ""}}>Toungup</option>
					<option value="Ann" {{$specificData->township == "Ann" ? "Selected" : ""}}>Ann</option>
					<option value="Buthidaung" {{$specificData->township == "Buthidaung" ? "Selected" : ""}}>Buthidaung</option>
					<option value="Gwa" {{$specificData->township == "Gwa" ? "Selected" : ""}}>Gwa</option>
					<option value="Kyaukpyu" {{$specificData->township == "Kyaukpyu" ? "Selected" : ""}}>Kyaukpyu</option>
					<option value="Kyauktaw" {{$specificData->township == "Kyauktaw" ? "Selected" : ""}}>Kyauktaw</option>
					<option value="Maungdaw" {{$specificData->township == "Maungdaw" ? "Selected" : ""}}>Maungdaw</option>
					<option value="Minbya" {{$specificData->township == "Minbya" ? "Selected" : ""}}>Minbya</option>
					<option value="MraukU" {{$specificData->township == "MraukU" ? "Selected" : ""}}>Mrauk-U</option>
					<option value="Munaung" {{$specificData->township == "Munaung" ? "Selected" : ""}}>Munaung</option>
					<option value="Myebon" {{$specificData->township == "Myebon" ? "Selected" : ""}}>Myebon</option>
					<option value="Pauktaw" {{$specificData->township == "Pauktaw" ? "Selected" : ""}}>Pauktaw</option>
					<option value="Ponnagyun" {{$specificData->township == "Ponnagyun" ? "Selected" : ""}}>Ponnagyun</option>
					<option value="Ramree" {{$specificData->township == "Ramree" ? "Selected" : ""}}>Ramree</option>
					<option value="Rathedaung" {{$specificData->township == "Rathedaung" ? "Selected" : ""}}>Rathedaung</option>

					<!-- Chin State (9) -->
					<option value="Hakha" {{$specificData->township == "Hakha" ? "Selected" : ""}}>Hakha</option>
					<option value="Mindat" {{$specificData->township == "Mindat" ? "Selected" : ""}}>Mindat</option>
					<option value="Falam" {{$specificData->township == "Falam" ? "Selected" : ""}}>Falam</option>
					<option value="Htantlang" {{$specificData->township == "Htantlang" ? "Selected" : ""}}>Htantlang</option>
					<option value="Kanpetlet" {{$specificData->township == "Kanpetlet" ? "Selected" : ""}}>Kanpetlet</option>
					<option value="Madupi" {{$specificData->township == "Madupi" ? "Selected" : ""}}>Madupi</option>
					<option value="Paletwa" {{$specificData->township == "Paletwa" ? "Selected" : ""}}>Paletwa</option>
					<option value="Tiddim" {{$specificData->township == "Tiddim" ? "Selected" : ""}}>Tiddim</option>
					<option value="Tonzang" {{$specificData->township == "Tonzang" ? "Selected" : ""}}>Tonzang</option>

					<!-- Kachin State (17) -->
					<option value="Myitkyina" {{$specificData->township == "Myitkyina" ? "Selected" : ""}}>Myitkyina</option>
					<option value="PutaO" {{$specificData->township == "PutaO" ? "Selected" : ""}}>Puta-O</option>
					<option value="Bhamo" {{$specificData->township == "Bhamo" ? "Selected" : ""}}>Bhamo</option>
					<option value="Hpakan" {{$specificData->township == "Hpakan" ? "Selected" : ""}}>Hpakan</option>
					<option value="Mogaung" {{$specificData->township == "Mogaung" ? "Selected" : ""}}>Mogaung</option>
					<option value="Mohnyin" {{$specificData->township == "Mohnyin" ? "Selected" : ""}}>Mohnyin</option>
					<option value="Momauk" {{$specificData->township == "Momauk" ? "Selected" : ""}}>Momauk</option>
					<option value="Shwegu" {{$specificData->township == "Shwegu" ? "Selected" : ""}}>Shwegu</option>
					<option value="Injangyang" {{$specificData->township == "Injangyang" ? "Selected" : ""}}>Injangyang</option>
					<option value="Kawnglanghpu" {{$specificData->township == "Kawnglanghpu" ? "Selected" : ""}}>Kawnglanghpu</option>
					<option value="Machanbaw" {{$specificData->township == "Machanbaw" ? "Selected" : ""}}>Machanbaw</option>
					<option value="Mansi" {{$specificData->township == "Mansi" ? "Selected" : ""}}>Mansi</option>
					<option value="Nogmung" {{$specificData->township == "Nogmung" ? "Selected" : ""}}>Nogmung</option>
					<option value="Sumprabum" {{$specificData->township == "Sumprabum" ? "Selected" : ""}}>Sumprabum</option>
					<option value="Tanai" {{$specificData->township == "Tanai" ? "Selected" : ""}}>Tanai</option>
					<option value="Tsawlaw" {{$specificData->township == "Tsawlaw" ? "Selected" : ""}}>Tsawlaw</option>
					<option value="Waingmaw" {{$specificData->township == "Waingmaw" ? "Selected" : ""}}>Waingmaw</option>

					<!-- Kayah State (7) -->
					<option value="Loikaw" {{$specificData->township == "Loikaw" ? "Selected" : ""}}>Loikaw</option>
					<option value="Bawlakhe" {{$specificData->township == "Bawlakhe" ? "Selected" : ""}}>Bawlakhe</option>
					<option value="Demoso" {{$specificData->township == "Demoso" ? "Selected" : ""}}>Demoso</option>
					<option value="Hpasawng" {{$specificData->township == "Hpasawng" ? "Selected" : ""}}>Hpasawng</option>
					<option value="Hpruso" {{$specificData->township == "Hpruso" ? "Selected" : ""}}>Hpruso</option>
					<option value="Mese" {{$specificData->township == "Mese" ? "Selected" : ""}}>Mese</option>
					<option value="Shadaw" {{$specificData->township == "Shadaw" ? "Selected" : ""}}>Shadaw</option>
				</select>
			</div>

			<div class="form-group mt-4" align="left">
				<label for="phone">Contact Phone No.</label>
				<input type="text" class="form-control" name="phone" placeholder="Enter your phone number" value="{{$specificData->phone}}">
			</div>

			<div class="form-group mt-4" align="left">
				<label for="phone">Reupload Images</label>
				<input class="form-control" name="file[]" multiple type="file" accept="image/*">
			</div>

			<div class="form-group mt-4" align="left">
				<label for="specialPost">Specical Post</label>&nbsp;&nbsp;
				<select class="form-control w-100" name="specialPost" style="padding: 5px;">
					<option value="Yes" {{$specificData->specialPost == "Yes" ? 'selected' : ''}}>Yes</option>
					<option value="No" {{$specificData->specialPost == "No" ? 'selected' : ''}}>No</option>
				</select>
				@if($specificData->specialPost == 'No')
				<p class="mt-2">Special Post will make your advertisement on the top of the list for "One Month"
					randomly. Only 15000 Kyats. Buying <b>Packages</b> will make you get special posts with much lower
					price and other benefits. If you want to know about <b>Packages</b> just CALL NOW one of these
					numbers.<br>09-955 063 982, 09-955 063 983, 09-955 063 984<br><a href="{{" /{$locale}/user/buy/credit/page"}}"
						class="btn btn-success">Buy Credit</a></p>
				@endif

				@if($specificData->specialPost == 'Yes')
				<p>Special Post will make your advertisement on the top of the list for "One Month" randomly. Only 15000
					Kyats. Buying <b>Packages</b> will make you get special posts with much lower price and other
					benefits. If you want to know about <b>Packages</b> just CALL NOW one of these numbers.<br>09-955
					063 982, 09-955 063 983, 09-955 063 984<br><a href="{{" /{$locale}/user/buy/credit/page"}}" class="btn btn-success">Buy Credit</a>
				</p>
				@endif
			</div>

			<div class="form-group mt-4" align="left">
				<label for="description">Description</label>
				<textarea class="form-control" rows="7" name="description" placeholder="Enter description">{{$specificData->description}}</textarea>
			</div>
			{{-- @endforeach --}}
			<button type="submit" class="btn btn-outline-success mt-4 w-100">Complete Edit</button>
		</form>
	</div>
</div>

@endsection

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		function show_checkboxes() {
			$('.checkboxes').hide();
			let p_type = $('#selectHL').val().toLowerCase();
			$('.' + p_type + 'checks').show();
		}

		show_checkboxes();
		$('#selectHL').change(show_checkboxes);

		$("#region").change(function () {
			var val = $(this).val();
			if (val == "Yangon") {
				$("#township").html(
					'<option value="Lanmadaw">Lanmadaw</option><option value="Latha">Latha</option><option value="Kyauktada">Kyauktada</option><option value="Pabedan">Pabedan</option><option value="Pazundaung">Pazundaung</option><option value="Ahlone">Ahlone</option><option value="Kyeemyindaing">Kyeemyindaing</option><option value="Sanchaung">Sanchaung</option><option value="Bahan">Bahan</option><option value="Botahtaung">Botahtaung</option><option value="Mingalartaungnyunt">Mingalartaungnyunt</option><option value="Tamwe">Tamwe</option><option value="Yankin">Yankin</option><option value="Dagon">Dagon</option><option value="DagonEast">Dagon Myothit (East)</option><option value="DagonNorth">Dagon Myothit (North)</option><option value="DagonSouth">Dagon Myothit (South)</option><option value="DagonSeik">Dagon Myothit (Seikkan)</option><option value="Kamaryut">Kamaryut</option><option value="Insein">Insein</option><option value="Hlaing">Hlaing</option><option value="Hlaingtharyar">Hlaingtharyar</option><option value="Mayangon">Mayangon</option><option value="Mingaladon">Mingaladon</option><option value="NorthOkkalapa">North Okkalapa</option><option value="SouthOkkalapa">South Okkalapa</option><option value="Thingangyun">Thingangyun</option><option value="Thaketa">Thaketa</option><option value="Thanlyin">Thanlyin</option><option value="Dala">Dala</option><option value="Dawbon">Dawbon</option><option value="Hmawbi">Hmawbi</option><option value="Hlegu">Hlegu</option><option value="Htantabin">Htantabin</option><option value="Kawhmu">Kawhmu</option><option value="Kayan">Kayan</option><option value="Kungyangon">Kungyangon</option><option value="Shwepyithar">Shwepyithar</option><option value="Taikkyi">Taikkyi</option><option value="Thongwa">Thongwa</option><option value="Twantay">Twantay</option><option value="Kyauktan">Kyauktan</option><option value="Seikgyikanaungto">Seikgyikanaungto</option><option value="PalaeMyothit">Palae Myothit</option>'
					);

			} else if (val == "Mandalay") {
				$("#township").html(
					'<option value="AungMyayTharZan">Aung Myay Thar Zan</option><option value="ChanAyeTharZan">Chan Aye Thar Zan</option><option value="MaharAungMyay">Mahar Aung Myay</option><option value="ChanMyaTharSi">Chan Mya Thar Si</option><option value="PyiGyiTanKon">Pyi Gyi Tan Kon</option><option value="Amarapura">Amarapura</option><option value="PaTheinGyi">Pa Thein Gyi</option><option value="NayPyiTaw">Nay Pyi Taw</option><option value="Pyinmana">Pyinmana</option><option value="Tatkon">Tatkon</option><option value="Lewe">Lewe</option><option value="Dekkhinathiri">Dekkhinathiri</option><option value="Ottarathiri">Ottarathiri</option><option value="Pobbathiri">Pobbathiri</option><option value="Zabuthiri">Zabuthiri</option><option value="Zeyathiri">Zeyathiri</option><option value="PyinOoLwin">Pyin Oo Lwin</option><option value="Madaya">Madaya</option><option value="Singu">Singu</option><option value="Thabeikkyin">Thabeikkyin</option><option value="Mogok">Mogok</option><option value="Kyaukpadaung">Kyaukpadaung</option><option value="Kyaukse">Kyaukse</option><option value="Sintgaing">Sintgaing</option><option value="Myittha">Myittha</option><option value="TadaU">Tada-U</option><option value="Myingyan">Myingyan</option><option value="Thaungtha">Thaungtha</option><option value="Natogyi">Natogyi</option><option value="Nyaung-U">Nyaung-U</option><option value="Meiktila">Meiktila</option><option value="Mahlaing">Mahlaing</option><option value="Thazi">Thazi</option><option value="Wundwin">Wundwin</option><option value="Pyawbwe">Pyawbwe</option><option value="Yamethin">Yamethin</option>'
					);

			} else if (val == "Bago") {
				$("#township").html(
					'<option value="Bago">Bago</option><option value="DaikU">Daik-U</option><option value="Kawa">Kawa</option><option value="Thanatpin">Thanatpin</option><option value="Waw">Waw</option><option value="Nyaunglebin">Nyaunglebin</option><option value="Shwegyin">Shwegyin</option><option value="Pyay">Pyay</option><option value="Paukkaung">Paukkaung</option><option value="Thegon">Thegon</option><option value="Shwedaung">Shwedaung</option><option value="Padaung">Padaung</option><option value="Paungde">Paungde</option><option value="Nattalin">Nattalin</option><option value="Zigon">Zigon</option><option value="Tharrawaddy">Tharrawaddy</option><option value="Gyobingauk">Gyobingauk</option><option value="Letpadan">Letpadan</option><option value="Minhla">Minhla</option><option value="Monyo">Monyo</option><option value="Okpho">Okpho</option>option value="Okpho">Okpho</option><option value="Taungoo">Taungoo</option><option value="Oktwin">Oktwin</option><option value="Tantabin">Tantabin</option><option value="Yedashe">Yedashe</option><option value="Pyu">Pyu</option><option value="Kyauktaga">Kyauktaga</option><option value="Kyaukkyi">Kyaukkyi</option><option value="HpaYarGyi">Hpa Yar Gyi</option>'
					);

			} else if (val == "Ayeyarwady") {
				$("#township").html(
					'<option value="Bogale">Bogale</option><option value="Danubyu">Danubyu</option><option value="Einme">Einme</option><option value="Hinthada">Hinthada</option><option value="Ingapu">Ingapu</option><option value="Kangyidaunt">Kangyidaunt</option><option value="Kyaiklat">Kyaiklat</option><option value="Kyangin">Kyangin</option><option value="Kyaunggon">Kyaunggon</option><option value="Kyonpyaw">Kyonpyaw</option><option value="Labutta">Labutta</option><option value="Lemyethna">Lemyethna</option><option value="Maubin">Maubin</option><option value="Mawlamyinegyun">Mawlamyinegyun</option><option value="Myanaung">Myanaung</option><option value="Myaungmya">Myaungmya</option><option value="Ngapudaw">Ngapudaw</option><option value="Nyaungdon">Nyaungdon</option><option value="Pantanaw">Pantanaw</option><option value="Pathein">Pathein</option><option value="Pyapon">Pyapon</option><option value="Thabaung">Thabaung</option><option value="Wakema">Wakema</option><option value="Yegyi">Yegyi</option><option value="Zalun">Zalun</option>'
					);

			} else if (val == "Magway") {
				$("#township").html(
					'<option value="Aunglan">Aunglan</option><option value="Chauk">Chauk</option><option value="Gangaw">Gangaw</option><option value="Kamma">Kamma</option><option value="Magway">Magway</option><option value="Minbu">Minbu</option><option value="Mindon">Mindon</option><option value="Minhla">Minhla</option><option value="Myaing">Myaing</option><option value="Myothit">Myothit</option><option value="Natmauk">Natmauk</option><option value="Ngape">Ngape</option><option value="Pakokku">Pakokku</option><option value="Pauk">Pauk</option><option value="Pwintbyu">Pwintbyu</option><option value="Salin">Salin</option><option value="Saw">Saw</option><option value="Seikphyu">Seikphyu</option><option value="Sidoktaya">Sidoktaya</option><option value="Sinbaungwe">Sinbaungwe</option><option value="Taungdwingyi">Taungdwingyi</option><option value="Thayet">Thayet</option><option value="Tilin">Tilin</option><option value="Yenangyaung">Yenangyaung</option><option value="Yesagyo">Yesagyo</option>'
					);

			} else if (val == "Sagaing") {
				$("#township").html(
					'<option value="Sagaing">Sagaing</option><option value="Monywa">Monywa</option><option value="Shwebo">Shwebo</option><option value="Tabayin">Tabayin</option><option value="Katha">Katha</option><option value="Ayadaw">Ayadaw</option><option value="Banmauk">Banmauk</option><option value="Budalin">Budalin</option><option value="ChaungU">Chaung-U</option><option value="Hkamti">Hkamti</option><option value="Homalin">Homalin</option><option value="Indaw">Indaw</option><option value="Kale">Kale</option><option value="Kalewa">Kalewa</option><option value="kanbalu">kanbalu</option><option value="Kani">Kani</option><option value="Kawlin">Kawlin</option><option value="KhinU">Khin-U</option><option value="Kyunhla">Kyunhla</option><option value="Lahe">Lahe</option><option value="Mawlaik">Mawlaik</option><option value="Mingin">Mingin</option><option value="Myaung">Myaung</option><option value="Myinmu">Myinmu</option><option value="Nanyun">Nanyun</option><option value="Pale">Pale</option><option value="Paungbyin">Paungbyin</option><option value="Pinlebu">Pinlebu</option><option value="Salingyi">Salingyi</option><option value="Tamu">Tamu</option><option value="Taze">Taze</option><option value="Tigyaing">Tigyaing</option><option value="Wetlet">Wetlet</option><option value="Wuntho">Wuntho</option><option value="YeU">Ye-U</option><option value="Yinmabin">Yinmabin</option>'
					);

			}
			if (val == "Tanintharyi") {
				$("#township").html(
					'<option value="Dawei">Dawei</option><option value="Kawthoung">Kawthoung</option><option value="Myeik">Myeik</option><option value="Bokpyin">Bokpyin</option><option value="Kyunsu">Kyunsu</option><option value="Palaw">Palaw</option><option value="Tanintharyi">Tanintharyi</option><option value="Thayetchaung">Thayetchaung</option><option value="Yebyu">Yebyu</option>'
					);

			} else if (val == "Shan") {
				$("#township").html(
					'<option value="Taunggyi">Taunggyi</option><option value="Kengtung">Kengtung</option><option value="Tachileik">Tachileik</option><option value="Hsipaw">Hsipaw</option><option value="Kyuakme">Kyuakme</option><option value="Lashio">Lashio</option><option value="Muse">Muse</option><option value="Nawnghkio">Nawnghkio</option><option value="Hopong">Hopong</option><option value="Kalaw">Kalaw</option><option value="Loilen">Loilen</option><option value="Nyaungshwe">Nyaungshwe</option><option value="Pindaya">Pindaya</option><option value="Pinlaung">Pinlaung</option><option value="Matman">Matman</option><option value="Monghpyak">Monghpyak</option><option value="Monghsat">Monghsat</option><option value="Mongkhet">Mongkhet</option><option value="Mongla">Mongla</option><option value="Mongping">Mongping</option><option value="Mongton">Mongton</option><option value="Mongyang">Mongyang</option><option value="Mongyawng">Mongyawng</option><option value="Hopang">Hopang</option><option value="Hseni">Hseni</option><option value="Konkyan">Konkyan</option><option value="Kunlong">Kunlong</option><option value="Kutkai">Kutkai</option><option value="Laukkaing">Laukkaing</option><option value="Mabein">Mabein</option><option value="Mongmao">Mongmao</option><option value="Mongmit">Mongmit</option><option value="Mongyai">Mongyai</option><option value="Namhsan">Namhsan</option><option value="Namtu">Namtu</option><option value="Nanhkan">Nanhkan</option><option value="Pangsang">Pangsang</option><option value="Pangwaun">Pangwaun</option><option value="Tangyan">Tangyan</option><option value="Hsihseng">Hsihseng</option><option value="Kunhing">Kunhing</option><option value="Kyethi">Kyethi</option><option value="Laihka">Laihka</option><option value="Langkho">Langkho</option><option value="Lawksawk">Lawksawk</option><option value="Mawkmai">Mawkmai</option><option value="Monghsu">Monghsu</option><option value="Mongkaung">Mongkaung</option><option value="Mongnai">Mongnai</option><option value="Mongpan">Mongpan</option><option value="Nansang">Nansang</option><option value="Pekon">Pekon</option><option value="Ywangan">Ywangan</option>'
					);

			} else if (val == "Kayin") {
				$("#township").html(
					'<option value="HpaAn">Hpa-An</option>option value="Kawkareik">Kawkareik</option><option value="Myawaddy">Myawaddy</option><option value="Thandaung">Thandaung</option><option value="Hlaingbwe">Hlaingbwe</option><option value="Hpapun">Hpapun</option><option value="KyainSeikgyi">Kyain Seikgyi</option>'
					);

			} else if (val == "Mon") {
				$("#township").html(
					'<option value="Kyaikto">Kyaikto</option><option value="Mawlamyine">Mawlamyine</option><option value="Thaton">Thaton</option><option value="Bilin">Bilin</option><option value="Chaungzon">Chaungzon</option><option value="Kyaikmaraw">Kyaikmaraw</option><option value="Mudon">Mudon</option><option value="Paung">Paung</option><option value="Thanbyuzayat">Thanbyuzayat</option><option value="Ye">Ye</option>'
					);

			} else if (val == "Rakhine") {
				$("#township").html(
					'<option value="Sittwe">Sittwe</option><option value="Thandwe">Thandwe</option><option value="Toungup">Toungup</option><option value="Ann">Ann</option><option value="Buthidaung">Buthidaung</option><option value="Gwa">Gwa</option><option value="Kyaukpyu">Kyaukpyu</option><option value="Kyauktaw">Kyauktaw</option><option value="Maungdaw">Maungdaw</option><option value="Minbya">Minbya</option><option value="MraukU">Mrauk-U</option><option value="Munaung">Munaung</option><option value="Myebon">Myebon</option><option value="Pauktaw">Pauktaw</option><option value="Ponnagyun">Ponnagyun</option><option value="Ramree">Ramree</option><option value="Rathedaung">Rathedaung</option>'
					);

			} else if (val == "Chin") {
				$("#township").html(
					'<option value="Hakha">Hakha</option><option value="Mindat">Mindat</option><option value="Falam">Falam</option><option value="Htantlang">Htantlang</option><option value="Kanpetlet">Kanpetlet</option><option value="Madupi">Madupi</option><option value="Paletwa">Paletwa</option><option value="Tiddim">Tiddim</option><option value="Tonzang">Tonzang</option>'
					);

			} else if (val == "Kachin") {
				$("#township").html(
					'<option value="Myitkyina">Myitkyina</option><option value="PutaO">Puta-O</option><option value="Bhamo">Bhamo</option><option value="Hpakan">Hpakan</option><option value="Mogaung">Mogaung</option><option value="Mohnyin">Mohnyin</option><option value="Momauk">Momauk</option><option value="Shwegu">Shwegu</option><option value="Injangyang">Injangyang</option><option value="Kawnglanghpu">Kawnglanghpu</option><option value="Machanbaw">Machanbaw</option><option value="Mansi">Mansi</option><option value="Nogmung">Nogmung</option><option value="Sumprabum">Sumprabum</option><option value="Tanai">Tanai</option><option value="Tsawlaw">Tsawlaw</option><option value="Waingmaw">Waingmaw</option>'
					);

			} else if (val == "Kayah") {
				$("#township").html(
					'<option value="Loikaw">Loikaw</option><option value="Bawlakhe">Bawlakhe</option><option value="Demoso">Demoso</option><option value="Hpasawng">Hpasawng</option><option value="Hpruso">Hpruso</option><option value="Mese">Mese</option><option value="Shadaw">Shadaw</option>'
					);
			}
		})
	})
</script>