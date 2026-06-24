let UpgradeMobileDevice = ($) => {
    var ajaxurl = ajax_object.ajaxurl;
   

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

    function getStandardizedCarrierName(name) {
        const nameMap = {
            "Rogers Wireless": "Rogers Wireless",
            "Rogers CA": "Rogers Wireless",
            "Tellus Wireless": "Telus Mobility",
            "Tellus CA": "Telus Mobility",
            "Telus CA": "Telus Mobility",
            "Telus Wireless" : "Telus Mobility",
            "Campugen Inc": "Campugen",
            "Campugen": "Campugen",
            "Microserve": "Microserve"
        };
        
        return nameMap[name] || name; // Default to the original name if not in the list
    }

    $('.update-employee-details').on('click', async function (e) {
        e.preventDefault();

        const email = $('#uemail').val();
        const emp_nonce_field = $('#emp_nonce_field').val();
        const proSku = $('#proSku').val();
        var userRoles = await getUserRoleByEmail(email);
        // reset all form fields
        $(".cart").find('input[type="text"], input[type="email"], input[type="number"], select').val('');

        // Collect data
        $('#uemail').val(email);
        $('#emp_nonce_field').val(emp_nonce_field);
        $('#proSku').val(proSku);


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
                    $("input[name='current_cost_centre']").val(data.CostCentre);

                    $("input[name='manager_fname']").val(data.ManagerFirstName);
                    $("input[name='manager_lname']").val(data.ManagerLastName);
                    $("input[name='manager_email']").val(data.ManagerEmailId);

                    // Populate carrier, device model, subscription status and service type
                    $("input[name='carrier']").val(WirelessCarriers[serviceTypeFstIndex]);
                    $("input[name='deviceModel']").val(DeviceModels[serviceTypeFstIndex]);
                    $("input[name='subsStatus']").val(CarrierStatus[serviceTypeFstIndex]);
                    $("input[name='ServiceType']").val(cleanServiceTypes[serviceTypeFstIndex]);


                    // Ppulate carrier with first valid value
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

    // get mobile devices
    $(document).on('change', '#mobileNo', async function () {
        var email = $('#uemail').val();
        var userRoles = await getUserRoleByEmail(email);
        console.log(userRoles, 'userRoles');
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
        $(".service_type").val(ServiceType[index]);



        /*if ($('.accordion_body').is(':visible')) {
            $(".accordion_body").slideUp(300);
            $(".plusminus").text('+');
        } */

    });




    function generateSlug(title) {
        return title
            .toLowerCase() // Convert to lowercase
            .trim() // Remove leading and trailing spaces
            .replace(/[^a-z0-9\s-]/g, "") // Remove special characters
            .replace(/\s+/g, "-") // Replace spaces with hyphens
            .replace(/-+/g, "-"); // Remove multiple hyphens
    }



    $('.accordion_head_upgrade_accessories').on('click', function (e) {
        var obj = $(this);
        obj.parent().find('.fluid-loader-container').hide();
    })

   





}

export { UpgradeMobileDevice };