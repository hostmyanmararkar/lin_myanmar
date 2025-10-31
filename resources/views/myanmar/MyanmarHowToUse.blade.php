@extends('layout/myanmarMaster')

@section('title', 'How To Use')

@section('content')

    <div class="container mt-5">

        <div class="row">
            <div class="col-md-12">
                <div class="accordion" id="accordionExample">
                  <div class="card">
                    <div class="card-header" id="headingOne">
                      <h2 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" style="text-decoration: none;">
                          <h5>၁။ အေကာင့္ဖြင့္ဖို ့ဘာေျကာင့္လိုအပ္တာလဲ?</h5>
                        </button>
                      </h2>
                    </div>

                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                      <div class="card-body">
                        <p>ေျကာ္ျငာပို ့စ္တင္ရန္အရင္ဦးဆံုး အေကာင့္ဖြင့္ဖို ့လိုအပ္ပါတယ္။ အေကာင့္ဖြင့္ထားျခင္းမရွိပါက အျခားသူမ်ားတင္ထားေသာေျကာ္ျငာမ်ားကိုသာျကည့္နိုင္ပါသည္။
                            @if(!session('username'))
                                <br><a href="{{url('myanmar/user/register')}}">အေကာင့္ဖြင့္ရန္နွိပ္ပါ!</a>
                            @endif
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="card">
                    <div class="card-header" id="headingTwo">
                      <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" style="text-decoration: none;">
                          <h5>၂။ ခရက္ဒစ္ပိြဳင့္ဆိုတာဘာလဲ?</h5>
                        </button>
                      </h2>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                      <div class="card-body">
                        <p>ခရက္ဒစ္ပိြဳင့္ ေတြကိုအသံုးျပဳကာေျကာ္ျငာတင္နိုင္ျပီး တင္ထားေသာေျကာ္ျငာကိုလည္း အထူးေျကာ္ျငာအျဖစ္အဆင့္ျမွင့္တင္နိုင္ပါသည္။ အထူးေျကာျငာမဟုတ္ပါက ခရက္ဒစ္ပိြဳင့္ ၁၅,၀၀၀ သင့္မည္ျဖစ္ျပီး အထူးေျကာ္ျငာလုပ္လိုပါက ခရက္ဒစ္ပိြဳင့္ ၃၀,၀၀၀ က်သင့္ပါမည္။<br> <b><i>မွတ္ခ်က္ - အေကာင့္အသစ္ဖြင့္ျပီးလ်ွင္ေျကာ္ျငာ ၁၀ခု(ျမန္မာေငြ ၁၅၀,၀၀၀ က်ပ္ဖိုး) Free တင္နိုင္ပါသည္။</i></b>
                            @if(session('username'))
                                <br><a href="{{url('myanmar/user/buy/credit/page')}}">ခရက္ဒစ္ပိြဳင့္ဝယ္ရန္နွိပ္ပါ!</a>
                            @endif
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="card">
                    <div class="card-header" id="headingThree">
                      <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" style="text-decoration: none;">
                          <h5>၃။ အထူးေျကာ္ျငာဆိုတာဘာလဲ?</h5>
                        </button>
                      </h2>
                    </div>
                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                      <div class="card-body">
                        <p>အထူးေျကာ္ျငာေတြဟာ ေျကာ္ျငာေတြထဲမွာဦးစားေပးေဖာ္ျပျခင္းခံရတဲ့ေျကာ္ျငာအမ်ိဳးအစားပါ။ အထူးေျကာ္ျငာေတြဟာထိပ္ပိုင္းမွာေဖာ္ျပျခင္းခံရတာေျကာင့္ ဝယ္မည့္သူ၊ ငွားမည့္သူတို ့၏စိတ္ဝင္စားျကည့္ရွုမွုကုိမ်ားစြာရရွိနိုင္ပါသည္။ အထူးေျကာ္ျငာကိုေျကာ္ျငာတင္ကတည္းက တစ္ခါတည္းလုပ္ခဲ့လို ့ရသလို ေျကာ္ျငာတင္ျပီးေနာက္ပိုင္းေျကာ္ျငာ၏ ျပင္ဆင္ရန္ ကိုနွိပ္ျပီးလည္းအထူးေျကာ္ျငာသို ့ေျပာင္းလဲနိုင္ပါသည္။
                            @if(session('username'))
                                <br><a href="{{url('myanmar/user/show/myAccount/page',session('username'))}}">အထူးေျကာ္ျငာမ်ားေျပာင္းရန္နွိပ္ပါ!</a>
                            @endif
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="card">
                    <div class="card-header" id="headingFour">
                      <h2 class="mb-0">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour" style="text-decoration: none;">
                          <h5>၄။ ဘာသာစကားဘယ္လိုေျပာင္းရမလဲ?</h5>
                        </button>
                      </h2>
                    </div>
                    <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                      <div class="card-body">
                        <p>ျမန္မာဘာသာစကားသို ့ေျပာင္းခ်င္ပါက ျမန္မာ ကိုနွိပ္ျပီးေျပာင္းနိုင္ပါသည္။ အဂၤလိပ္ဘာသာစကားသို ့ေျပာင္းလိုပါက EN ကိုနွိပ္ျပီးေျပာင္းနိုင္ပါသည္။</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>

@endsection