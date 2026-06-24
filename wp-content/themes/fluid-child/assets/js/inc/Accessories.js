let Accessories = ($) =>{
    console.log('Accessories function loaded');

    var ajaxurl = ajax_object.ajaxurl;

    // function getAccessories(carrier, deviceModel) {
    //     const obj = $('.accordion_head_accessories_page');
    //     $.ajax({
    //         url: ajaxurl,  
    //         type: 'POST',
    //         data: {
    //             action: 'get_accessories_only', 
    //             carrier: carrier,
    //             deviceModel : deviceModel
    //         },
    //         success: function(response) {
    //             if (response) {
    //                 obj.parent().find(".accordion_body").html(response);
    //             }
    //         }
    //     });
    // }

    // $(document).ready(function () {
    //     //get accessories list
    //     const carrier = $(".carrier_name").val().trim();
    //     const deviceModel =  $(".device_model").val().trim(); // Trim to remove any extra spaces
    //     getAccessories(carrier, deviceModel)
    // });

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
        console.log(ServiceType[index]);
        /////////////////////////////////
        // get accessories
        const carrier = $(".carrier_name").val().trim();
        const deviceModel =  $(".device_model").val().trim(); // Trim to remove any extra spaces
        // getAccessories(carrier, deviceModel)
        ///////////////////////////////


        // if ($('.accordion_body').is(':visible')) {
        //     $(".accordion_body").slideUp(300);
        //     $(".plusminus").text('+');
        // }

    });


    //get accessories list
    /*
    $('.accordion_head_accessories_page').on('click', function (e) {
        //e.preventDefault();
    


        var obj = $(this);
        
        const carrier = $(".carrier_name").val().trim();
        //const deviceModel = $('#proName').val();
        const deviceModel =  $(".device_model").val().trim(); // Trim to remove any extra spaces

        console.log(carrier+" "+deviceModel);
        
        if(!obj.parent().hasClass("acc_loaded")){
        
            $.ajax({
                url: ajaxurl,  
                type: 'POST',
                data: {
                    action: 'get_accessories_only', 
                    carrier: carrier,
                    deviceModel : deviceModel
                },
                success: function(response) {
                    
                    if (response) {
                    
                        
                        obj.parent().find(".accordion_body").html(response);
                        obj.parent().addClass("acc_loaded");
                        obj.parent().find('.fluid-loader-container').hide();
                    
                            // if ($('.accordion_body').is(':visible')) {
                            //     $(".accordion_body").slideUp(300);
                            //     $(".plusminus").text('+');
                            // }
                            // if ($(this).next(".accordion_body").is(':visible')) {
                            //     $(this).next(".accordion_body").slideUp(300);
                            //     $(this).children(".plusminus").text('+');
                            // } else {
                            //     $(this).next(".accordion_body").slideDown(300);
                            //     $(this).children(".plusminus").text('-');
                            // }
                        
                    } else {
                        
                        alert("No accessories found.");
                    }
                },
                error: function(xhr, status, error) {
                    
                    console.error("AJAX error:", status, error);
                    alert("There was an error loading the content.");
                }
            });
        }
    });
    */

    //price section start for accessories 

    // const priceElement = document.querySelector('.wcpa_price_outer');
    

    // function formatPrice(price) {
    //     price = parseFloat(price); // Ensure it's a number
    //     return price.toFixed(2);
    // }

    // $(document).change('.mob_device',function(){
    //     let obj = $(this);
	// 	console.log('checked');
       

    //      // Create an array to hold the values of selected checkboxes
    //     var TotalAccessoriesPrice = generate_total_cost_of_accessoties($);
    //     $('.TotalAccessoriesPrice .wcpa_field_price').html("$"+ formatPrice(TotalAccessoriesPrice) );
    //     $('.calculatePrice').val(TotalAccessoriesPrice);
        

    //     if (priceElement) {
            
    //         let TotalPrice = TotalAccessoriesPrice;
    //         priceElement.innerHTML = "<span>$</span>"+formatPrice(TotalPrice);
    //         //console.log('new test' , TotalPrice);
    //     }

    // });

    // function generate_total_cost_of_accessoties($){
    //     var selectedValues = [];
    //     var TotalAccessoriesPrice = 0;
    //     // Loop through all the selected checkboxes
    //     $('.mob_device:checked').each(function() {
    //         // Get the value of each selected checkbox
            
    //         selectedValues.push({
    //             value: $(this).val(),
    //             price: $(this).data('price'),
    //             qty:$(this).closest('.device-check').find('.acc_qty').val()
    //         });
    //         var price = +$(this).data('price');
    //         var qty = +$(this).closest('.device-check').find('.acc_qty').val();
    //         TotalAccessoriesPrice = TotalAccessoriesPrice + (price*qty)
    //     });
    //     return TotalAccessoriesPrice;
    // }

}
export {Accessories};