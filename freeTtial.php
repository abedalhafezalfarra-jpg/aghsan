<!DOCTYPE html>
<html dir="rtl" lang="ar">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>أغصان - إنشاء حساب تجريبي مجاني</title>
    <link rel="stylesheet" href="css/style.css" />
    <style>
      .freeTrial .np {
        background-color: rgba(15, 66, 41, 0.52) !important;
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: #ffffff !important;
        padding: 26px 22px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
      }
      .freeTrial .np a,
      .freeTrial .np p,
      .freeTrial .np h1,
      .freeTrial .np span {
        color: #ffffff !important;
      }
      .freeTrial #register_form .field-control {
        display: block;
        width: 75% !important;
        max-width: 100%;
        height: 44px !important;
        line-height: 1.4 !important;
        margin: 0 auto 12px auto !important;
        padding: 10px 14px !important;
        box-sizing: border-box !important;
        background-color: rgba(255, 255, 255, 0.92) !important;
        color: #1f2937 !important;
        border: 1px solid rgba(255, 255, 255, 0.7) !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        font-family: inherit !important;
        opacity: 1 !important;
      }
      .freeTrial #register_form input::placeholder {
        color: #52606d !important;
      }
      .freeTrial #register_form p {
        width: 75%;
        margin: 6px auto 12px auto;
        text-align: right;
      }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
  </head>
  <body class="freeTrial">
    <div class="back">
      <div class="np">
        <h1><i>أغصان</i></h1>
        <a href="">قم بإنشاء حساب تجريبي <span>مجاني</span></a>
        <br /><br />
        <div class="n">
          <form method="POST" id="register_form">
            <input type="text" placeholder="الاسم الأول" name="fname" id="fname" class="field-control" />
            <input type="text" placeholder="الاسم الثاني" name="lname" id="lname" class="field-control" />
            <input type="email" placeholder="الإيميل" name="email" id="email" class="field-control" />
            <input type="password" placeholder="كلمة السر" name="password" id="password" class="field-control" />

            <p>
              يجب أن تتكون كلمة المرور الخاصة بك من 8 أحرف على الأقل، وتحتوي على رقم واحد على الأقل، وتحتوي على مزيج من الأحرف الكبيرة والصغيرة
            </p>
            <input
              type="password"
              placeholder="تأكيد كلمة المرور"
              name="confirmpassword"
              id="confirm_password"
              class="field-control"
            />
            <div style="margin-top: 7px;" id="CheckPasswordMatch"></div>

            <input type="text" placeholder="اسم العمل" name="industryName" id="industryName" class="field-control" />

            <select name="typeOFindustry" id="typeOFindustry" class="field-control">
              <option value="">نوع النشاط</option>
              <option value="education">التعليم</option>
              <option value="cleaning">التنظيف</option>
              <option value="sports">الرياضة</option>
              <option value="animal">تربية حيوانات</option>
              <option value="health">الصحة</option>
              <option value="industry">الصناعة</option>
            </select>

            <select name="teamSize" id="teamSize" class="field-control">
              <option value="">حجم الفريق</option>
              <option value="justMe">أنا فقط</option>
              <option value="1-5">1-5</option>
              <option value="5-10">5-10</option>
              <option value="10-20">10-20</option>
              <option value="20-50">20-50</option>
            </select>

            <select name="average_monthly_revenue" id="average_monthly_revenue" class="field-control">
              <option value="">معدل الايرادات شهرياً</option>
              <option value="$0 - $5,000">$0 - $5,000</option>
              <option value="$5,001 - $10,000">$5,001 - $10,000</option>
              <option value="$10,001 - $20,000">$10,001 - $20,000</option>
              <option value="$20,001 - $40,000">$20,001 - $40,000</option>
              <option value="$40,001 - $100,000">$40,001 - $100,000</option>
              <option value="$100,000+">$100,000+</option>
            </select>

            <select name="country_id" id="country_id" class="field-control">
              <option value="">الدولة</option>
              <option value="12">افغانستان</option>
              <option value="258">جزر آلاند</option>
              <option value="13">ألبانيا</option>
              <option value="14">الجزائر</option>
              <option value="15">ساموا الامريكية</option>
              <option value="16">اندورا</option>
              <option value="17">انغولا</option>
              <option value="18">بحرين</option>
              <option value="19">بنقلادش</option>
              <option value="20">باربادوس</option>
              <option value="21">برازيل</option>
              <option value="42">British Indian Ocean Territory</option>
              <option value="43">Brunei</option>
              <option value="44">Bulgaria</option>
              <option value="45">Burkina Faso</option>
              <option value="46">Burundi</option>
              <option value="47">Cambodia</option>
              <option value="48">Cameroon</option>
              <option value="49">Canada</option>
              <option value="50">Cape Verde</option>
              <option value="51">Cayman Islands</option>
              <option value="52">Central African Republic</option>
              <option value="53">Chad</option>
              <option value="54">Chile</option>
              <option value="55">China</option>
              <option value="56">Christmas Island</option>
              <option value="57">Cocos (Keeling) Islands</option>
              <option value="58">Colombia</option>
              <option value="59">Comoros</option>
              <option value="60">Congo</option>
              <option value="61">Congo The Democratic Republic Of The</option>
              <option value="62">Cook Islands</option>
              <option value="63">Costa Rica</option>
              <option value="64">Cote D'Ivoire (Ivory Coast)</option>
              <option value="65">Croatia (Hrvatska)</option>
              <option value="66">Cuba</option>
              <option value="261">Curacao</option>
              <option value="67">Cyprus</option>
              <option value="68">Czech Republic</option>
              <option value="69">Denmark</option>
              <option value="70">Djibouti</option>
              <option value="71">Dominica</option>
              <option value="72">Dominican Republic</option>
              <option value="73">East Timor</option>
              <option value="269">East Timor</option>
              <option value="74">Ecuador</option>
              <option value="75">Egypt</option>
              <option value="76">El Salvador</option>
              <option value="77">Equatorial Guinea</option>
              <option value="78">Eritrea</option>
              <option value="79">Estonia</option>
              <option value="80">Ethiopia</option>
              <option value="81">External Territories of Australia</option>
              <option value="82">Falkland Islands</option>
              <option value="83">Faroe Islands</option>
              <option value="84">Fiji Islands</option>
              <option value="85">Finland</option>
              <option value="86">France</option>
              <option value="87">French Guiana</option>
              <option value="88">French Polynesia</option>
              <option value="89">French Southern Territories</option>
              <option value="90">Gabon</option>
              <option value="91">Gambia The</option>
              <option value="92">Georgia</option>
              <option value="93">Germany</option>
              <option value="94">Ghana</option>
              <option value="95">Gibraltar</option>
              <option value="96">Greece</option>
              <option value="97">Greenland</option>
              <option value="98">Grenada</option>
              <option value="99">Guadeloupe</option>
              <option value="100">Guam</option>
              <option value="101">Guatemala</option>
              <option value="262">Guernsey</option>
              <option value="102">Guernsey and Alderney</option>
              <option value="103">Guinea</option>
              <option value="104">Guinea-Bissau</option>
              <option value="105">Guyana</option>
              <option value="106">Haiti</option>
              <option value="107">Heard and McDonald Islands</option>
              <option value="108">Honduras</option>
              <option value="109">Hong Kong S.A.R.</option>
              <option value="110">Hungary</option>
              <option value="111">Iceland</option>
              <option value="112">India</option>
              <option value="113">Indonesia</option>
              <option value="114">Iran</option>
              <option value="115">Iraq</option>
              <option value="116">Ireland</option>
              <option value="263">Isle Of Man</option>
              <option value="117">Israel</option>
              <option value="118">Italy</option>
              <option value="119">Jamaica</option>
              <option value="120">Japan</option>
              <option value="264">Jersey</option>
              <option value="122">Jordan</option>
              <option value="123">Kazakhstan</option>
              <option value="124">Kenya</option>
              <option value="125">Kiribati</option>
              <option value="126">Korea North</option>
              <option value="127">Korea South</option>
              <option value="265">Kosovo</option>
              <option value="128">Kuwait</option>
              <option value="129">Kyrgyzstan</option>
              <option value="130">Laos</option>
              <option value="131">Latvia</option>
              <option value="132">Lebanon</option>
              <option value="133">Lesotho</option>
              <option value="134">Liberia</option>
              <option value="135">Libya</option>
              <option value="136">Liechtenstein</option>
              <option value="137">Lithuania</option>
              <option value="138">Luxembourg</option>
              <option value="139">Macau S.A.R.</option>
              <option value="140">Macedonia</option>
              <option value="141">Madagascar</option>
              <option value="142">Malawi</option>
              <option value="143">Malaysia</option>
              <option value="144">Maldives</option>
              <option value="145">Mali</option>
              <option value="146">Malta</option>
              <option value="147">Man (Isle of)</option>
              <option value="148">Marshall Islands</option>
              <option value="149">Martinique</option>
              <option value="150">Mauritania</option>
              <option value="151">Mauritius</option>
              <option value="152">Mayotte</option>
              <option value="153">Mexico</option>
              <option value="154">Micronesia</option>
              <option value="155">Moldova</option>
              <option value="156">Monaco</option>
              <option value="157">Mongolia</option>
              <option value="266">Montenegro</option>
              <option value="158">Montserrat</option>
              <option value="159">Morocco</option>
              <option value="160">Mozambique</option>
              <option value="161">Myanmar</option>
              <option value="162">Namibia</option>
              <option value="163">Nauru</option>
              <option value="164">Nepal</option>
              <option value="166">Netherlands</option>
              <option value="165">Netherlands Antilles</option>
              <option value="167">New Caledonia</option>
              <option value="11">New Zealand</option>
              <option value="169">Nicaragua</option>
              <option value="170">Niger</option>
              <option value="171">Nigeria</option>
              <option value="172">Niue</option>
              <option value="173">Norfolk Island</option>
              <option value="174">Northern Mariana Islands</option>
              <option value="175">Norway</option>
              <option value="176">Oman</option>
              <option value="177">Pakistan</option>
              <option value="178">Palau</option>
              <option value="179">Palestinian Territory Occupied</option>
              <option value="180">Panama</option>
              <option value="181">Papua new Guinea</option>
              <option value="182">Paraguay</option>
              <option value="183">Peru</option>
              <option value="184">Philippines</option>
              <option value="185">Pitcairn Island</option>
              <option value="186">Poland</option>
              <option value="187">Portugal</option>
              <option value="188">Puerto Rico</option>
              <option value="189">Qatar</option>
              <option value="190">Reunion</option>
              <option value="191">Romania</option>
              <option value="192">Russia</option>
              <option value="193">Rwanda</option>
              <option value="259">Saint Barthelemy</option>
              <option value="194">Saint Helena</option>
              <option value="195">Saint Kitts And Nevis</option>
              <option value="196">Saint Lucia</option>
              <option value="267">Saint Martin</option>
              <option value="197">Saint Pierre and Miquelon</option>
              <option value="198">Saint Vincent And The Grenadines</option>
              <option value="199">Samoa</option>
              <option value="200">San Marino</option>
              <option value="201">Sao Tome and Principe</option>
              <option value="202">Saudi Arabia</option>
              <option value="203">Senegal</option>
              <option value="204">Serbia</option>
              <option value="205">Seychelles</option>
              <option value="206">Sierra Leone</option>
              <option value="207">Singapore</option>
              <option value="268">Sint Maarten</option>
              <option value="208">Slovakia</option>
              <option value="209">Slovenia</option>
              <option value="210">Smaller Territories of the UK</option>
              <option value="211">Solomon Islands</option>
              <option value="212">Somalia</option>
              <option value="213">South Africa</option>
              <option value="214">South Georgia</option>
              <option value="215">South Sudan</option>
              <option value="216">Spain</option>
              <option value="217">Sri Lanka</option>
              <option value="218">Sudan</option>
              <option value="219">Suriname</option>
              <option value="220">Svalbard And Jan Mayen Islands47</option>
              <option value="221">Swaziland</option>
              <option value="222">Sweden</option>
              <option value="223">Switzerland</option>
              <option value="224">Syria</option>
              <option value="225">Taiwan</option>
              <option value="226">Tajikistan</option>
              <option value="227">Tanzania</option>
              <option value="228">Thailand</option>
              <option value="229">Togo</option>
              <option value="230">Tokelau</option>
              <option value="231">Tonga</option>
              <option value="232">Trinidad And Tobago</option>
              <option value="233">Tunisia</option>
              <option value="234">Turkey</option>
              <option value="235">Turkmenistan</option>
              <option value="236">Turks And Caicos Islands</option>
              <option value="237">Tuvalu</option>
              <option value="238">Uganda</option>
              <option value="239">Ukraine</option>
              <option value="240">United Arab Emirates</option>
              <option value="241">United Kingdom</option>
              <option value="242">United States</option>
              <option value="243">United States Minor Outlying Islands</option>
              <option value="244">Uruguay</option>
              <option value="245">Uzbekistan</option>
              <option value="246">Vanuatu</option>
              <option value="247">Vatican City State (Holy See)</option>
              <option value="248">Venezuela</option>
              <option value="249">Vietnam</option>
              <option value="250">Virgin Islands (British)</option>
              <option value="251">Virgin Islands (US)</option>
              <option value="252">Wallis And Futuna Islands</option>
              <option value="253">Western Sahara</option>
              <option value="254">Yemen</option>
              <option value="255">Yugoslavia</option>
              <option value="256">Zambia</option>
              <option value="257">Zimbabwe</option>
            </select>

            <input type="text" placeholder="رقم الهاتف" name="phoneNum" id="phoneNum" class="field-control" />

            <br />
            <p>أنا لست روبوت <input type="checkbox" id="check" /></p>
            <button
              type="button"
              id="register"
              value="Submit"
              style="color: white; background: #136d3d; padding: 10px 40px; border-radius: 3px;"
            >
              انشاء الحساب
            </button>
            <br /><br />
          </form>
        </div>
        <br />
      </div>
    </div>

    <script>
      $(document).ready(function () {
        $("#register").on("click", function () {
          var first_name = $.trim($("#fname").val());
          var last_name = $.trim($("#lname").val());
          var email = $.trim($("#email").val());
          var password = $("#password").val() || "";
          var confirm_password = $("#confirm_password").val() || "";
          var isChecked = $("#check").is(":checked");

          if (
            first_name === "" ||
            last_name === "" ||
            email === "" ||
            password === "" ||
            confirm_password === "" ||
            !isChecked
          ) {
            alert("الرجاء تعبئة كافة الحقول المطلوبة!");
            return;
          }

          if (password !== confirm_password) {
            alert("كلمة المرور وتأكيد كلمة المرور غير متطابقتين!");
            return;
          }

          if (password.length < 8) {
            alert("كلمة المرور يجب ان تكون 8 أحرف أو أكثر");
            return;
          }

          $.ajax({
            type: "POST",
            data: $("#register_form").serialize(),
            url: "registeration.php",
            success: function (data) {
              if ($.trim(data) === "1") {
                window.location.href = "login.php?show=1";
              } else {
                alert($.trim(data) || "حدث خطأ أثناء إنشاء الحساب");
              }
            }
          });
        });

        $("#confirm_password").on("keyup", function () {
          var password = $("#password").val();
          var confirmPassword = $("#confirm_password").val();
          if (password !== confirmPassword) {
            $("#CheckPasswordMatch").html("Password does not match !").css("color", "red");
          } else {
            $("#CheckPasswordMatch").html("Password match !").css("color", "green");
          }
        });
      });
    </script>
  </body>
</html>