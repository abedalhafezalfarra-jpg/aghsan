<?php
    session_start();
    if(!isset($_SESSION["firstname"])) {
        header("Location: freetrial.php");
        exit();
    }
?>

               
                <input type="text" placeholder="اسم العمل" name="fname"style="width: 75%;"/>
                <select   style="color:  dimgrey;">
                  <option value="education" style="color: dimgrey;">التعليم  </option>
                  <option value="cleaning"style="color: dimgrey;">التنظيف   </option>
                  <option value="education" style="color: dimgrey;">الرياضة  </option>
                  <option value="aneimal" style="color: dimgrey;">تربية حيوانات  </option>
                  <option value="health" style="color: dimgrey;">الصحة  </option>
                  <option value="industry" style="color: dimgrey;">الصناعة  </option>
                  </select>
                  <select   style="color:  dimgrey;">
                    <option value="teamSize" style="color: dimgrey;">حجم الفريق  </option>
                    <option value="justMe"style="color: dimgrey;">انا فقط   </option>
                    <option value="1-5" style="color: dimgrey;">1-5 </option>
                    <option value="5-10" style="color: dimgrey;"> 5-10 </option>
                    <option value="10-20" style="color: dimgrey;">10-20</option>
                    <option value="20-50" style="color: dimgrey;">20-50  </option>
                    </select>
                    <select name="average_monthly_revenue" id="average_monthly_revenue" style="color:  dimgrey;" >
                        <option value="" label="معدل الايرادات شهرياً">معدل الايرادات شهرياً</option>
                        
                        <option value="$0 - $5,000" label="$0 - $5,000">$0 - $5,000</option>
                        <option value="$5,001 - $10.000" label="$5,001 - $10.000">$5,001 - $10.000</option>
                        <option value="$10.001 - $20.000" label="$10.001 - $20.000">$10.001 - $20.000</option>
                        <option value="$20.001 - $40.000" label="$20.001 - $40.000">$20.001 - $40.000</option>
                        <option value="$40.001 - $100.000" label="$40.001 - $100.000">$40.001 - $100.000</option>
                        <option value="$100,000+" label="$100,000+">$100,000+</option>
                    </select>
                    <select name="country_id" id="country_id" style="color:  dimgrey;">
                        <option value="" label="الدولة">الدولة</option>
                        <option value="12" label="افغانستان">افغانستان</option>
                        <option value="258" label=" جزر آلاند">جزر آلاند</option>
                        <option value="13" label="ألبانيا">ألبانيا</option>
                        <option value="14" label="الجزائر">الجزائر</option>
                        <option value="15" label=" ساموا الامريكية">ساموا الامريكية</option>
                        <option value="16" label="اندورا">اندورا</option>
                        <option value="17" label="انغولا">انغولا</option>
                        <option value="18" label="بحرين">بحرين</option>
                        <option value="19" label="بنقلادش">بنقلادش</option>
                        <option value="20" label="باربادوس">باربادوس</option>
                        <option value="21" label="برازيل">برازيل</option>
                        <option value="42" label="British Indian Ocean Territory">British Indian Ocean Territory</option>
                        <option value="43" label="Brunei">Brunei</option>
                        <option value="44" label="Bulgaria">Bulgaria</option>
                        <option value="45" label="Burkina Faso">Burkina Faso</option>
                        <option value="46" label="Burundi">Burundi</option>
                        <option value="47" label="Cambodia">Cambodia</option>
                        <option value="48" label="Cameroon">Cameroon</option>
                        <option value="49" label="Canada">Canada</option>
                        <option value="50" label="Cape Verde">Cape Verde</option>
                        <option value="51" label="Cayman Islands">Cayman Islands</option>
                        <option value="52" label="Central African Republic">Central African Republic</option>
                        <option value="53" label="Chad">Chad</option>
                        <option value="54" label="Chile">Chile</option>
                        <option value="55" label="China">China</option>
                        <option value="56" label="Christmas Island">Christmas Island</option>
                        <option value="57" label="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                        <option value="58" label="Colombia">Colombia</option>
                        <option value="59" label="Comoros">Comoros</option>
                        <option value="60" label="Congo">Congo</option>
                        <option value="61" label="Congo The Democratic Republic Of The">Congo The Democratic Republic Of The</option>
                        <option value="62" label="Cook Islands">Cook Islands</option>
                        <option value="63" label="Costa Rica">Costa Rica</option>
                        <option value="64" label="Cote D&#39;Ivoire (Ivory Coast)">Cote D'Ivoire (Ivory Coast)</option>
                        <option value="65" label="Croatia (Hrvatska)">Croatia (Hrvatska)</option>
                        <option value="66" label="Cuba">Cuba</option>
                        <option value="261" label="Curacao">Curacao</option>
                        <option value="67" label="Cyprus">Cyprus</option>
                        <option value="68" label="Czech Republic">Czech Republic</option>
                        <option value="69" label="Denmark">Denmark</option>
                        <option value="70" label="Djibouti">Djibouti</option>
                        <option value="71" label="Dominica">Dominica</option>
                        <option value="72" label="Dominican Republic">Dominican Republic</option>
                        <option value="73" label="East Timor">East Timor</option>
                        <option value="269" label="East Timor">East Timor</option>
                        <option value="74" label="Ecuador">Ecuador</option>
                        <option value="75" label="Egypt">Egypt</option>
                        <option value="76" label="El Salvador">El Salvador</option>
                        <option value="77" label="Equatorial Guinea">Equatorial Guinea</option>
                        <option value="78" label="Eritrea">Eritrea</option>
                        <option value="79" label="Estonia">Estonia</option>
                        <option value="80" label="Ethiopia">Ethiopia</option>
                        <option value="81" label="External Territories of Australia">External Territories of Australia</option>
                        <option value="82" label="Falkland Islands">Falkland Islands</option>
                        <option value="83" label="Faroe Islands">Faroe Islands</option>
                        <option value="84" label="Fiji Islands">Fiji Islands</option>
                        <option value="85" label="Finland">Finland</option>
                        <option value="86" label="France">France</option>
                        <option value="87" label="French Guiana">French Guiana</option>
                        <option value="88" label="French Polynesia">French Polynesia</option>
                        <option value="89" label="French Southern Territories">French Southern Territories</option>
                        <option value="90" label="Gabon">Gabon</option>
                        <option value="91" label="Gambia The">Gambia The</option>
                        <option value="92" label="Georgia">Georgia</option>
                        <option value="93" label="Germany">Germany</option>
                        <option value="94" label="Ghana">Ghana</option>
                        <option value="95" label="Gibraltar">Gibraltar</option>
                        <option value="96" label="Greece">Greece</option>
                        <option value="97" label="Greenland">Greenland</option>
                        <option value="98" label="Grenada">Grenada</option>
                        <option value="99" label="Guadeloupe">Guadeloupe</option>
                        <option value="100" label="Guam">Guam</option>
                        <option value="101" label="Guatemala">Guatemala</option>
                        <option value="262" label="Guernsey">Guernsey</option>
                        <option value="102" label="Guernsey and Alderney">Guernsey and Alderney</option>
                        <option value="103" label="Guinea">Guinea</option>
                        <option value="104" label="Guinea-Bissau">Guinea-Bissau</option>
                        <option value="105" label="Guyana">Guyana</option>
                        <option value="106" label="Haiti">Haiti</option>
                        <option value="107" label="Heard and McDonald Islands">Heard and McDonald Islands</option>
                        <option value="108" label="Honduras">Honduras</option>
                        <option value="109" label="Hong Kong S.A.R.">Hong Kong S.A.R.</option>
                        <option value="110" label="Hungary">Hungary</option>
                        <option value="111" label="Iceland">Iceland</option>
                        <option value="112" label="India">India</option>
                        <option value="113" label="Indonesia">Indonesia</option>
                        <option value="114" label="Iran">Iran</option>
                        <option value="115" label="Iraq">Iraq</option>
                        <option value="116" label="Ireland">Ireland</option>
                        <option value="263" label="Isle Of Man">Isle Of Man</option>
                        <option value="117" label="Israel">Israel</option>
                        <option value="118" label="Italy">Italy</option>
                        <option value="119" label="Jamaica">Jamaica</option>
                        <option value="120" label="Japan">Japan</option>
                        <option value="264" label="Jersey">Jersey</option>
                        <option value="122" label="Jordan">Jordan</option>
                        <option value="123" label="Kazakhstan">Kazakhstan</option>
                        <option value="124" label="Kenya">Kenya</option>
                        <option value="125" label="Kiribati">Kiribati</option>
                        <option value="126" label="Korea North">Korea North</option>
                        <option value="127" label="Korea South">Korea South</option>
                        <option value="265" label="Kosovo">Kosovo</option>
                        <option value="128" label="Kuwait">Kuwait</option>
                        <option value="129" label="Kyrgyzstan">Kyrgyzstan</option>
                        <option value="130" label="Laos">Laos</option>
                        <option value="131" label="Latvia">Latvia</option>
                        <option value="132" label="Lebanon">Lebanon</option>
                        <option value="133" label="Lesotho">Lesotho</option>
                        <option value="134" label="Liberia">Liberia</option>
                        <option value="135" label="Libya">Libya</option>
                        <option value="136" label="Liechtenstein">Liechtenstein</option>
                        <option value="137" label="Lithuania">Lithuania</option>
                        <option value="138" label="Luxembourg">Luxembourg</option>
                        <option value="139" label="Macau S.A.R.">Macau S.A.R.</option>
                        <option value="140" label="Macedonia">Macedonia</option>
                        <option value="141" label="Madagascar">Madagascar</option>
                        <option value="142" label="Malawi">Malawi</option>
                        <option value="143" label="Malaysia">Malaysia</option>
                        <option value="144" label="Maldives">Maldives</option>
                        <option value="145" label="Mali">Mali</option>
                        <option value="146" label="Malta">Malta</option>
                        <option value="147" label="Man (Isle of)">Man (Isle of)</option>
                        <option value="148" label="Marshall Islands">Marshall Islands</option>
                        <option value="149" label="Martinique">Martinique</option>
                        <option value="150" label="Mauritania">Mauritania</option>
                        <option value="151" label="Mauritius">Mauritius</option>
                        <option value="152" label="Mayotte">Mayotte</option>
                        <option value="153" label="Mexico">Mexico</option>
                        <option value="154" label="Micronesia">Micronesia</option>
                        <option value="155" label="Moldova">Moldova</option>
                        <option value="156" label="Monaco">Monaco</option>
                        <option value="157" label="Mongolia">Mongolia</option>
                        <option value="266" label="Montenegro">Montenegro</option>
                        <option value="158" label="Montserrat">Montserrat</option>
                        <option value="159" label="Morocco">Morocco</option>
                        <option value="160" label="Mozambique">Mozambique</option>
                        <option value="161" label="Myanmar">Myanmar</option>
                        <option value="162" label="Namibia">Namibia</option>
                        <option value="163" label="Nauru">Nauru</option>
                        <option value="164" label="Nepal">Nepal</option>
                        <option value="166" label="Netherlands">Netherlands</option>
                        <option value="165" label="Netherlands Antilles">Netherlands Antilles</option>
                        <option value="167" label="New Caledonia">New Caledonia</option>
                        <option value="11" label="New Zealand">New Zealand</option>
                        <option value="169" label="Nicaragua">Nicaragua</option>
                        <option value="170" label="Niger">Niger</option>
                        <option value="171" label="Nigeria">Nigeria</option>
                        <option value="172" label="Niue">Niue</option>
                        <option value="173" label="Norfolk Island">Norfolk Island</option>
                        <option value="174" label="Northern Mariana Islands">Northern Mariana Islands</option>
                        <option value="175" label="Norway">Norway</option>
                        <option value="176" label="Oman">Oman</option>
                        <option value="177" label="Pakistan">Pakistan</option>
                        <option value="178" label="Palau">Palau</option>
                        <option value="179" label="Palestinian Territory Occupied">Palestinian Territory Occupied</option>
                        <option value="180" label="Panama">Panama</option>
                        <option value="181" label="Papua new Guinea">Papua new Guinea</option>
                        <option value="182" label="Paraguay">Paraguay</option>
                        <option value="183" label="Peru">Peru</option>
                        <option value="184" label="Philippines">Philippines</option>
                        <option value="185" label="Pitcairn Island">Pitcairn Island</option>
                        <option value="186" label="Poland">Poland</option>
                        <option value="187" label="Portugal">Portugal</option>
                        <option value="188" label="Puerto Rico">Puerto Rico</option>
                        <option value="189" label="Qatar">Qatar</option>
                        <option value="190" label="Reunion">Reunion</option>
                        <option value="191" label="Romania">Romania</option>
                        <option value="192" label="Russia">Russia</option>
                        <option value="193" label="Rwanda">Rwanda</option>
                        <option value="259" label="Saint Barthelemy">Saint Barthelemy</option>
                        <option value="194" label="Saint Helena">Saint Helena</option>
                        <option value="195" label="Saint Kitts And Nevis">Saint Kitts And Nevis</option>
                        <option value="196" label="Saint Lucia">Saint Lucia</option>
                        <option value="267" label="Saint Martin">Saint Martin</option>
                        <option value="197" label="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                        <option value="198" label="Saint Vincent And The Grenadines">Saint Vincent And The Grenadines</option>
                        <option value="199" label="Samoa">Samoa</option>
                        <option value="200" label="San Marino">San Marino</option>
                        <option value="201" label="Sao Tome and Principe">Sao Tome and Principe</option>
                        <option value="202" label="Saudi Arabia">Saudi Arabia</option>
                        <option value="203" label="Senegal">Senegal</option>
                        <option value="204" label="Serbia">Serbia</option>
                        <option value="205" label="Seychelles">Seychelles</option>
                        <option value="206" label="Sierra Leone">Sierra Leone</option>
                        <option value="207" label="Singapore">Singapore</option>
                        <option value="268" label="Sint Maarten">Sint Maarten</option>
                        <option value="208" label="Slovakia">Slovakia</option>
                        <option value="209" label="Slovenia">Slovenia</option>
                        <option value="210" label="Smaller Territories of the UK">Smaller Territories of the UK</option>
                        <option value="211" label="Solomon Islands">Solomon Islands</option>
                        <option value="212" label="Somalia">Somalia</option>
                        <option value="213" label="South Africa">South Africa</option>
                        <option value="214" label="South Georgia">South Georgia</option>
                        <option value="215" label="South Sudan">South Sudan</option>
                        <option value="216" label="Spain">Spain</option>
                        <option value="217" label="Sri Lanka">Sri Lanka</option>
                        <option value="218" label="Sudan">Sudan</option>
                        <option value="219" label="Suriname">Suriname</option>
                        <option value="220" label="Svalbard And Jan Mayen Islands47">Svalbard And Jan Mayen Islands47</option>
                        <option value="221" label="Swaziland">Swaziland</option>
                        <option value="222" label="Sweden">Sweden</option>
                        <option value="223" label="Switzerland">Switzerland</option>
                        <option value="224" label="Syria">Syria</option>
                        <option value="225" label="Taiwan">Taiwan</option>
                        <option value="226" label="Tajikistan">Tajikistan</option>
                        <option value="227" label="Tanzania">Tanzania</option>
                        <option value="228" label="Thailand">Thailand</option>
                        <option value="229" label="Togo">Togo</option>
                        <option value="230" label="Tokelau">Tokelau</option>
                        <option value="231" label="Tonga">Tonga</option>
                        <option value="232" label="Trinidad And Tobago">Trinidad And Tobago</option>
                        <option value="233" label="Tunisia">Tunisia</option>
                        <option value="234" label="Turkey">Turkey</option>
                        <option value="235" label="Turkmenistan">Turkmenistan</option>
                        <option value="236" label="Turks And Caicos Islands">Turks And Caicos Islands</option>
                        <option value="237" label="Tuvalu">Tuvalu</option>
                        <option value="238" label="Uganda">Uganda</option>
                        <option value="239" label="Ukraine">Ukraine</option>
                        <option value="240" label="United Arab Emirates">United Arab Emirates</option>
                        <option value="241" label="United Kingdom">United Kingdom</option>
                        <option value="242" label="United States">United States</option>
                        <option value="243" label="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                        <option value="244" label="Uruguay">Uruguay</option>
                        <option value="245" label="Uzbekistan">Uzbekistan</option>
                        <option value="246" label="Vanuatu">Vanuatu</option>
                        <option value="247" label="Vatican City State (Holy See)">Vatican City State (Holy See)</option>
                        <option value="248" label="Venezuela">Venezuela</option>
                        <option value="249" label="Vietnam">Vietnam</option>
                        <option value="250" label="Virgin Islands (British)">Virgin Islands (British)</option>
                        <option value="251" label="Virgin Islands (US)">Virgin Islands (US)</option>
                        <option value="252" label="Wallis And Futuna Islands">Wallis And Futuna Islands</option>
                        <option value="253" label="Western Sahara">Western Sahara</option>
                        <option value="254" label="Yemen">Yemen</option>
                        <option value="255" label="Yugoslavia">Yugoslavia</option>
                        <option value="256" label="Zambia">Zambia</option>
                        <option value="257" label="Zimbabwe">Zimbabwe</option> 
                    </select>
                        <input type="text" placeholder="رقم الهاتف " name="fname"style="width: 75%;color:  dimgrey;"/>

                        <br>
                


</form>
