@extends('layout/myanmarMaster')

@section('title', 'Agent Details')

@section('content')
	
	<style type="text/css">

		div, select, option, button{
			font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
		}

	</style>

	@foreach($agentDetail as $spec)
		<div class="container-fluid mt-4">
			<div class="mt-3 d-none" style="background: #000; padding: 50px;" align="center">
				<h1 class="text-white">Advertisement Area</h1>
			</div>

			<h4 class="text-secondary mt-5">{{$spec->name}} ၏အေသးစိတ္အခ်က္အလက္မ်ား</h4>
			<hr class="bg-dark" align="left" style="width: 85%;">

			<div class="row">
				<div class="col-md-6 mt-5">
					<img class="img-fluid" src="{{asset('storage/'.$spec->img)}}">
				</div>
				<div class="col-md-6 mt-5">
					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">အမည္</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->name}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">ဖုန္းနံပါတ္</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->phone}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">အီးေမးလ္</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->email}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">အေရာင္းေျကာ္ျငာမ်ား</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{count($salePosts)}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">အငွားေျကာ္ျငာမ်ား</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{count($rentPosts)}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">ေျကာ္ျငာအားလံုး</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{count($allPosts)}}</h5>
						</div>
					</div>

					<div class="row mb-4">
						<div class="col-md-4 mb-2">
							<h5 class="mt-3 text-danger" style="display: inline;">လိပ္စာ</h5>
						</div>
						<div class="col-md-8">
							<h5 style="display: inline;">{{$spec->address}}</h5>
						</div>
					</div>
				</div>
			</div>
		</div>
	@endforeach

	<div class="container mt-5">
		<div class="mb-3 mt-5 d-none" style="background: #000; padding: 50px;" align="center">
			<h1 class="text-white">Advertisement Area</h1>
		</div>

	    <ul class="nav nav-tabs">
	    	@foreach($agentDetail as $spec)
				<li class="nav-item mt-4">
			    	<a class="nav-link active" href="{{url('myanmar/user/agent/detail/page/'.$spec->id)}}">ေျကာ္ျငာအားလံုုး</a>
			  	</li>
			  	<li class="nav-item mt-4">
			    	<a class="nav-link" href="{{url('myanmar/user/agent/detail/sell/page/'.$spec->id)}}">အေရာင္းေျကာ္ျငာမ်ား</a>
			  	</li>
			  	<li class="nav-item mt-4">
			    	<a class="nav-link" href="{{url('myanmar/user/agent/detail/rent/page/'.$spec->id)}}">အငွားေျကာ္ျငာမ်ား</a>
			  	</li>
			@endforeach
		</ul>

		<h4 class="text-secondary mt-5">{{$spec->name}} ၏ပို ့စ္အားလံုး</h4>
			<hr class="bg-dark" align="left" style="width: 85%;">

		<div class="mt-5 bg-light" style="padding: 1%;">
	    	@foreach($agentDetail as $spec)
				<h5 class="text-secondary">ေျကာ္ျငာအားလံုး ({{$spec->total_posts}})</h5>
				<h5 class="text-secondary mt-3">အေရာင္းေျကာ္ျငာမ်ား ({{count($sale)}})</h5>
				<h5 class="text-secondary mt-3">ေရာင္းထြက္ျပီးေျကာ္ျငာမ်ား ({{count($soldout)}})</h5>
				<h5 class="text-secondary mt-3">အငွားေျကာ္ျငာမ်ား ({{count($rent)}})</h5>
				<h5 class="text-secondary mt-3">ငွားထြက္ျပီးေျကာ္ျငာမ်ား ({{count($rentout)}})</h5>
	    	@endforeach
	    </div>

        <div class="row" align="left">
        	@if(!session('normal'))
        		@if(!session('specialPost'))
		            @foreach($specialPost as $post)
		                <div class="col-md-10" id="myCard">
		                    <a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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

								            	,&nbsp;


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
	            @foreach($posts as $post)
		            <div class="col-md-10" id="myCard">
		                    <a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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

								            	,&nbsp;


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

    <div class="container mt-5">
    	@if(session('pp'))
    		<h2 class="text-secondary">{{session('pp')}}</h2>
    		<hr class="bg-dark">
    	@endif
	        <div class="row" align="left">
	        	@if(session('normal'))
	        		@if(session('specialPost'))
			            @foreach($specialPost as $post)
			                <div class="col-md-10" id="myCard">
		                    <a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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

								            	,&nbsp;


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
			        @foreach(array_reverse(session('normal')) as $post)
			            <div class="col-md-10" id="myCard">
		                    <a id="myParent" href="{{action('myanmarController@MyanmarPostDetail', $post->id)}}" style="text-decoration: none; color: #000;">
							<div class="col-md-12" id="myCard">
						        <div class="card mt-5">
						           @if(unserialize($post->imgs) == null)
						                <div class="row">
						                	<div class="col-md-6">
						                		<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/imgs/noImg.png')}}"></img>
						                	</div>
						            @endif
						            @if(unserialize($post->imgs) != null)
						            	<div class="row">
						            		<div class="col-md-6">
						            			<img class="card-img-top img-fluid" style="height: 300px;" src="{{asset('/storage/'.unserialize($post->imgs)[0])}}"></img>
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

								            	,&nbsp;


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