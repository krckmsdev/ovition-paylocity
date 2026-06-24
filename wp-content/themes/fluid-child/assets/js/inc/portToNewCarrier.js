let portToNewCarrier = ($) =>{
    var ajaxurl = ajax_object.ajaxurl;
    var single_add_to_cart_button = $('.single_add_to_cart_button');
    //single_add_to_cart_button.hide();
    let html = `
        <h6 style="border-bottom: 1px solid #c6d0e9;padding-bottom: 9px;">Pricing Details  *Hardware pricing is a one-time charge.</h6>
        <div class="DeviceSelected">
        <label class="wcpa_field_label">Mobile Device</label>
        <span class="wcpa_field_price">$0.00</span>
        </div>
        <div class="TotalOwnershipPrice">
        <label class="wcpa_field_label">Total Cost of Ownership (Annual)</label>
        <span class="wcpa_field_price">$0.00</span>
        </div>
        <div class="TotalAccessoriesPrice">
        <label class="wcpa_field_label">Total Cost of Accessories</label>
        <span class="wcpa_field_price">$0.00</span>
        <input type="hidden" class="calculatePrice" name="TotalAccessoriesPrice" value="0.00"/>
        </div><div class="wcpa_price_summary"><div class="wcpa_total"><span>Total</span><span class="wcpa_price_outer "><span>$</span>0.00</span></div></div>
    `;
    //$('.wcpa_form_outer').after(html);

    // get user role by email with async function
    async function getUserRoleByEmail(email) {
        try {
            const response = await fetch(ajaxurl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `action=get_user_role_by_email&email=${encodeURIComponent(email)}`
            });
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching user role:', error);
            return null;
        }
    }

    function getStandardizedCarrierName(name) {
        const nameMap = {
            "Rogers Wireless": "Rogers Wireless",
            "Rogers CA": "Rogers Wireless",
            "Tellus Wireless": "Tellus Wireless",
            "Tellus CA": "Tellus Wireless",
            "Telus CA": "Telus Mobility",
            "Telus Wireless" : "Telus Mobility",
            "Campugen Inc": "Campugen",
            "Campugen": "Campugen",
            "Microserve": "Microserve"
        };
        
        return nameMap[name] || name; // Default to the original name if not in the list
    }

    function getFirstNonEmptyValue(dataString) {
        return dataString.split(",")
            .map(item => item.trim())  // Remove spaces
            .find(item => item.length > 0) || null;  // Return first valid value or null
    }

    // Reusable function to filter JSON by allowed keys
    function filterJSON(data, allowedKeys) {
        let filteredData = {};
        $.each(data, function (key, value) {
            if (allowedKeys.includes(key)) {
                filteredData[key] = value;
            }
        });
        return filteredData;
    }



  

    $(document).on('change', '#mobileNo', function () {
        var subscriptionNumber = $(this).val();
        var index = $(this).find('option:selected').index();
        var otherData = $("#api_data").val();
		//alert (otherData);
        var parseOtherData = JSON.parse(otherData);
        var CarrierStatus = parseOtherData.CarrierStatus.split(",");
        var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");    
        var DeviceModel = parseOtherData.DeviceModel.split(",");
        var ServiceType = parseOtherData.ServiceType.split(",");
        //console.log(DeviceModel[index]);
        //console.log(index);

        // now update relative fields
        $(".carrier_name").val(WirelessCarrier[index]);
        $(".device_model").val(DeviceModel[index]);
        $(".subscription_status").val(CarrierStatus[index]);
        $(".service_types").val(ServiceType[index]);

        // if ($('.accordion_body').is(':visible')) {
        //     $(".accordion_body").slideUp(300);
        //     $(".plusminus").text('+');
        // }

    });

    function formatPrice(price) {
        price = parseFloat(price); // Ensure it's a number
        return price.toFixed(2);
    }

   
    $('.wirelessCarrier').change(async function (e){
        let serviceDevicetypeMap = {
            "Mobile voice/data":"Smartphone",
            "Mobile Data":"Data Only",
            "Mobile Voice":"Voice Only",
            "Tablet":"Tablet",
        };
        var email = $('#uemail').val();
        var userRoles = await getUserRoleByEmail(email);
            console.log(userRoles, 'userRoles');
        // unselect all other checkboxes
        $('.wirelessCarrier').not(this).prop('checked', false);
        if ($(this).is(":checked")) {
            let ApprovedCarrier = $(this).val();
            let deviceType = $('input[name=ServiceType]').val();
            let ServiceType = serviceDevicetypeMap[deviceType];


          
            
           // console.log(ServiceType,deviceType,serviceDevicetypeMap);
            $.ajax({
                url: ajaxurl,  
                type: 'POST',
                data: {
                    action: 'mobile_devices_by_carrieranddevicetype', 
                    wirelessCarrier: ApprovedCarrier,
                    DeviceType : ServiceType
                },
                success: function(response) {
                    
                    if (response) {
                        generate_mobile_devices_checkboxes($,response, userRoles).then(result => {
                            $('.mobileDevicesWrapper .accordion_body').html(result);
                            generate_total_price();
                        });
                        
                        
                        //console.log(response);
                    } else {
                        
                        
                    }
                },
                error: function(xhr, status, error) {
                    
                    console.error("AJAX error:", status, error);
                    alert("There was an error loading the content.");
                }
            });
        }
    });


    $('.employee-details-port').on('click', function (e) {
        //alert('test');
        e.preventDefault();
        // Collect data
        const email = $('#uemail').val();
        const emp_nonce_field = $('#emp_nonce_field').val();
        const proSku = $('#proSku').val();

        $.ajax({
            url: ajaxurl,
            type: 'POST',

            dataType: 'json',
            data: {
                action: 'get_emp_details',
                email: email,
                emp_nonce_field: emp_nonce_field,
                proSku: proSku
            },
            success: function (response) {
                console.log(response.data);

                if (response.success) {

                    var data = response.data;

                    console.log(data, 'data');

                    // Splitting the comma-separated values into arrays
                    var ServiceTypes = data.ServiceType.split(',');
                    var SubscriptionNumbers = data.SubscriptionNumber.split(',');
                    var WirelessCarriers = data.WirelessCarrier.split(',');
                    var DeviceModels = data.DeviceModel.split(',');
                    var CarrierStatus = data.CarrierStatus.split(',');
                    var LOSCostCentres = data.LOSCostCentre.split(',');


                    // Function to clean and filter the array
                    var cleanServiceTypes = ServiceTypes
                        .map(item => item.trim()) // Trim spaces
                        .filter((value, index) => value !== "" && index.toString().trim() !== ""); // Remove empty values

                    // Get the first index
                    var serviceTypeFstIndex = Object.keys(cleanServiceTypes)[0];

                     // Check if data is empty or all values are blank
                    if ($.isEmptyObject(data) || Object.values(data).every(value => value === "")) {
                        console.log("Response data is blank.");
                        $('.showUpgradeRequest').show();
                    }else{

                        $('.showUpgradeRequest').hide();
                    }

                    $("input[name='fname']").val(data.FirstName);
                    $("input[name='lname']").val(data.LastName);
                    $("input[name='losCostCenter']").val(data.CostCentre);
                    $("input[name='costCenter']").val(data.CostCentre);


                     // Populate carrier, device model, subscription status and service type
                     $("input[name='carrier']").val(WirelessCarriers[serviceTypeFstIndex]);
                     $("input[name='deviceModel']").val(DeviceModels[serviceTypeFstIndex]);
                     $("input[name='subsStatus']").val(CarrierStatus[serviceTypeFstIndex]);
                     $("input[name='ServiceType']").val(cleanServiceTypes[serviceTypeFstIndex]);


                    // Ppulate carrier  with first valid value
                    let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
                    let firstValidCarrier = carriers || "No Carrier Available";
                    $("input[name='carrier_name']").val(firstValidCarrier);

                    // poulate device model with first valid value
                    let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
                    let firstValidDeviceModel = deviceModels || "No Device Model Available";
                    $("input[name='device_model']").val(firstValidDeviceModel);

                    let carrierStatus = getFirstNonEmptyValue(data.CarrierStatus);
                    let firstValidCarrierStatus = carrierStatus || "No Status Available";
                    $("input[name='subscription_status']").val(firstValidCarrierStatus);



                    // Clear and repopulate the Wireless Mobile Number dropdown
                    let subscriptionDropdown = $("select[name='mobileNo']");
                    subscriptionDropdown.empty(); // Clears all existing options



                    let subscriptionNumbers = data.SubscriptionNumber.split(",");

                    subscriptionNumbers.forEach(function (number) {
                        subscriptionDropdown.append(`<option value="${number.trim()}">${number.trim()}</option>`);
                    });



                    $("input[name='api_data']").val(JSON.stringify(filterJSON(data, ['WirelessCarrier', 'DeviceModel', 'CarrierStatus', 'ServiceType'])));

                }

            }


        });
    });


    $(document).on('click','.mob_device',function(){
        $('.mob_device').not(this).prop('checked', false);
        if ($(this).is(":checked")) {
            
            let params = {
                deviceName : $(this).val(),
                price : $(this).data('price'),
                TcoPrice:$(this).data('tcoprice'),
            };
            let html = generate_mobile_pricing_table(params);
            $('.product-pricing-details-custom-new tbody').html(html);
            let accessoriesParams = {
                carrier: $('.wirelessCarrier:checked').val(),
                deviceModel : $('.mob_device:checked').val()
            };
            generate_accessories(accessoriesParams).then(result => {
                $('.accessorySelection').find(".accordion_body").html(result);
            });
            $('.TotalOwnershipPrice .wcpa_field_price').html('$'+formatPrice(params.TcoPrice));
            /*
            *
            */
           $('.DeviceSelected .wcpa_field_label').html(`Mobile Device: <strong>${params.deviceName}</strong>`);
           $('.DeviceSelected .wcpa_field_price').html('$'+formatPrice(params.price));
            generate_total_price();
            single_add_to_cart_button.show();
        }else{
            single_add_to_cart_button.hide();
        }

    });
    $(document).on('change','.accessoryItem',function(){
        let totalAccessoryPrice = generate_total_cost_of_accessories($);
        //console.log(totalAccessoryPrice);
        $('.TotalAccessoriesPrice .wcpa_field_price').html('$'+formatPrice(totalAccessoryPrice));
        $('.calculatePrice').val(totalAccessoryPrice);
        /*
        *
        */
        generate_total_price();
    });
    function generate_accessories(params) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: ajaxurl,  
                type: 'POST',
                data: {
                    action: 'get_accessories_func', 
                    carrier: params.carrier,
                    deviceModel: params.deviceModel
                },
                success: function(response) {
                    if (response) {
                        resolve(response); // ✅ Resolve the Promise with the response
                    } else {
                        reject("No accessories found.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", status, error);
                    reject(error); // ✅ Reject the Promise on error
                }
            });
        });
    }
    function generate_total_price(){
        let TcoPrice = +$('.mob_device:checked').data('tcoprice');
        let DeviceName = $('.mob_device:checked').val();
        let DevicePrice = +$('.mob_device:checked').data('price');
        let TotalAccesoryPrice = +$('.calculatePrice').val();
        let TotalPrice = TcoPrice + DevicePrice + TotalAccesoryPrice;


        TcoPrice = isNaN(TcoPrice) ? "00.00" : TcoPrice;
        let DeviceNameSummary = (DeviceName === undefined) ? "Mobile Device" : `Mobile Device:<strong>${DeviceName}</strong>`;
        DevicePrice = isNaN(DevicePrice) ? "00.00" : DevicePrice;
        TotalAccesoryPrice = isNaN(TotalAccesoryPrice) ? "00.00" : TotalAccesoryPrice;
        TotalPrice = isNaN(TotalPrice) ? "00.00" : TotalPrice;

        if(DeviceName == undefined){
            $('.product-pricing-details-custom-new tbody').html(`<tr style="background: #f3f1f1;"><td colspan="3"><div class="alert alert-warning">Please select Wireless Career and Mobile Device</div></td></tr>`);

            $('.accessorySelection tbody').html(`<tr style="background: #f3f1f1;"><td colspan="3"><div class="alert alert-warning">Please select Wireless Career and Mobile Device</div></td></tr>`);
        }

        $('.DeviceSelected .wcpa_field_label').html(DeviceNameSummary);
        $('.DeviceSelected .wcpa_field_price').html('$'+formatPrice(DevicePrice));
        $('.TotalOwnershipPrice .wcpa_field_price').html('$'+formatPrice(TcoPrice));

        if($('.accessoryItem:checked').val() == undefined){
            $('.TotalAccessoriesPrice .wcpa_field_price').html('$0.00');
            $('.calculatePrice').val(0);
        }
       

        $('.wcpa_price_summary .wcpa_price_outer').html('<span>$</span>'+formatPrice(TotalPrice));
       

        console.log('Generate Price:',DeviceName,TcoPrice,DevicePrice,TotalAccesoryPrice,TotalPrice);
    }
    function generate_mobile_pricing_table(params){
        let html = `<tr>
                <td> ${params.deviceName}:</td>
                <td>
                 $${formatPrice(params.price)} 
                    <input type="hidden" name="EquipmentPrice" value="${formatPrice(params.price)}">
                    <input type="hidden" name="deviceModel" value="${params.deviceName}">
                </td>
                <td>
                    <input type="text" readonly="" class="product-quentaty-new" name="product-quantity-new" min="1" value="1" style="width: 96px;
                    padding: 5px 15px 5px 36px;
                    text-align: left;">
                </td>
                </tr>
                <tr>
                <td>Total Cost of Ownership (Annual):</td>
                <td class="tco-price-new">
                $${formatPrice(params.TcoPrice)}
                    <input type="hidden" class="tcoprice" name="tcoprice" value="${formatPrice(params.TcoPrice)}">
                </td>
                <td class="">
                
                <input type="text" name="product-quantity-new-ownership" value="1" readonly="" style="
                    width: 96px;
                    padding: 5px 15px 5px 36px;
                    text-align: left;
                "> 
                </td>
            </tr>`;
            return html;
          
    }
    function generate_mobile_devices_checkboxes($,response, userRoles){
        return new Promise((resolve, reject) => {
           
           let html = `<table>`;

           html += `<thead>
                    <tr>
                    <th>Corporate Approved Device</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    </tr>
                    </thead>
                    <tbody>`;
        $.each(response.data,function(index, item){
             // Check if the userRoles array contains "employee" dont show the dedice Samsung J3 Prime
             if (userRoles.includes("employee") && item.DeviceModel === "Samsung J3 Prime" && item.Carrier === "Telus Mobility") {
                return;
            }

            
            html +=`<tr class="device-check">
            <td for="mob_device" class="dev-name">

                <input type="checkbox" class="mob_device" name="mob_device[]" value="${item.DeviceModel}" data-price="${item.EquipmentPrice}" data-TcoPrice="${item.TcoPrice}">

                <label>${item.DeviceModel}</label>

            </td>
            <td class="dev-price">

            $${formatPrice(item.EquipmentPrice)}

            </td>
            <td class="dev-qty">

                <input type="number" class="acc_qty" value="1" name="acc_qty[apple-headphones-with-lightning-connector]" readonly>

            </td>
        </tr>`;
        });
          html += `</tbody></table>`;        
            //return html;
            resolve(html);
        });
            
    } 
    function generate_total_cost_of_accessories($){
        var selectedValues = [];
        var TotalAccessoriesPrice = 0;
        // Loop through all the selected checkboxes
        $('.accessoryItem:checked').each(function() {
            // Get the value of each selected checkbox
            
            selectedValues.push({
                value: $(this).val(),
                price: $(this).data('price'),
                qty:$(this).closest('.device-check').find('.acc_qty').val()
            });
            var price = +$(this).data('price');
            var qty = +$(this).closest('.device-check').find('.acc_qty').val();
            TotalAccessoriesPrice = TotalAccessoriesPrice + (price*qty)
        });
        return TotalAccessoriesPrice;
    }
    
}
export {portToNewCarrier};