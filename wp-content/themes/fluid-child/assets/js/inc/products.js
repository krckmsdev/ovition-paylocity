/*
*For New Device Product
*/
let TotalCostofAccessories = ($) =>{
    var ajaxurl = ajax_object.ajaxurl;
    
    let tcoprice = $('.tcoprice').val();
   let DeviceModel = $('input[name = deviceModel ]').val();
   let EquipmentPrice = $('input[name = EquipmentPrice ]').val();
	let totalPrice = +tcoprice + +EquipmentPrice;
	console.log(totalPrice);
    function formatPrice(price) {
        price = parseFloat(price); // Ensure it's a number
        price = isNaN(price) ? "00.00" : price;
        return price.toFixed(2);
    }

    let html = `
    <h6 style="border-bottom: 1px solid #c6d0e9;padding-bottom: 9px;">Pricing Details  *Hardware pricing is a one-time charge.</h6>
     <div class="DeviceSelected">
        <label class="wcpa_field_label">Mobile Device: <strong>${DeviceModel}</strong></label>
        <span class="wcpa_field_price">$${formatPrice(EquipmentPrice)}</span>
        </div>
    <div class="TotalOwnershipPrice">
    <label class="wcpa_field_label">Total Cost of Ownership (Annual)</label>
    <span class="wcpa_field_price">$`+formatPrice(tcoprice)+`</span>
    </div>
    <div class="TotalAccessoriesPrice">
    <label class="wcpa_field_label">Total Cost of Accessories</label>
    <span class="wcpa_field_price">$0.00</span>
    <input type="hidden" class="calculatePrice" name="TotalAccessoriesPrice" value="0.00"/>
    </div><div class="wcpa_price_summary"><div class="wcpa_total @"><span>Total</span><span class="wcpa_price_outer "><span>$</span>`+formatPrice(totalPrice)+`</span></div></div>
    `;
    $('.wcpa_form_outer').after(html);

    const priceElement = document.querySelector('.wcpa_price_outer');
    //const price = priceElement.textContent.replace(/[^0-9.]/g, '');
    $(document).change('.acc_qty',function(){
        let obj = $(this);
        // Create an array to hold the values of selected checkboxes
       var TotalAccessoriesPrice = generate_total_cost_of_accessoties($);
       $('.TotalAccessoriesPrice .wcpa_field_price').html("$"+ formatPrice(TotalAccessoriesPrice));
       $('.calculatePrice').val(TotalAccessoriesPrice);
       /*
       *
       */
      
       /*
       commented 

       if (priceElement) {
           let TotalPrice = +price+TotalAccessoriesPrice;
           priceElement.innerHTML = "<span>$</span>"+formatPrice(TotalPrice);

           console.log('test 1', TotalPrice );
       }

       console.log('test test');
       */
    });
    $(document).change('.mob_device',function(){
        let obj = $(this);
		//console.log('checked');
        let quantity = $('input[name="product-quantity-new"]').val();
        //$('input[name="quantity"]').val(quantity);
        let tcoprice = $('.tcoprice').val();

         // Create an array to hold the values of selected checkboxes
        var TotalAccessoriesPrice = generate_total_cost_of_accessoties($);
        $('.TotalAccessoriesPrice .wcpa_field_price').html("$"+ formatPrice(TotalAccessoriesPrice) );
        $('.calculatePrice').val(TotalAccessoriesPrice);
        /*
        *
        */


        /*
       commented 
       
        if (priceElement) {
            let TotalPrice = +price+TotalAccessoriesPrice;
            priceElement.innerHTML = "<span>$</span>"+formatPrice(TotalPrice);
            console.log('test 2', TotalPrice);
        }
        // Log the selected values to the console
        //console.log(selectedValues,TotalAccessoriesPrice);
        */

        if (priceElement) {
             let equipmentPrice = +$('input[name = EquipmentPrice ]').val();
             let TotalPrice = (tcoprice * quantity) + TotalAccessoriesPrice + (EquipmentPrice * quantity);
            priceElement.innerHTML = "<span>$</span>"+formatPrice(TotalPrice);
            //console.log('new test' , TotalPrice);
        }

    });
    
    $('input[name="product-quantity-new"]').on('change', function() {
        // Get the quantity value
        let quantity = $(this).val();
        
        $('input[name="product-quantity-new-ownership"]').val(quantity);
        //$('input[name="quantity"]').val(quantity);
       let tcoprice = $('.tcoprice').val();
		let EquipmentPrice = $('input[name = EquipmentPrice]').val();
        //console.log(tcoprice);
        $('.DeviceSelected .wcpa_field_price').html('$'+formatPrice(EquipmentPrice * quantity));
        $('.TotalOwnershipPrice .wcpa_field_price').html('$'+formatPrice(tcoprice * quantity));


        // added
        var TotalAccessoriesPrice = generate_total_cost_of_accessoties($);
        if (priceElement) {
            let TotalPrice = (tcoprice * quantity) + TotalAccessoriesPrice + (EquipmentPrice * quantity);
            priceElement.innerHTML = "<span>$</span>"+formatPrice(TotalPrice);
            console.log( tcoprice * quantity, TotalAccessoriesPrice, EquipmentPrice * quantity,TotalPrice);
        }
    });

    
    
   /* var ownershipPrice = $('.ownership_price .wcpa_field_price').text();
    var numericPrice = ownershipPrice.replace('$', '').trim();
    // Output the ownership price
    console.log('Ownership Price:', numericPrice); // Output: "$825.00"

    if (numericPrice === "" || numericPrice === null) {

        var numericPrice = "825.00";
    }

    $('.tco-price-new').prepend("$"+numericPrice); */
        
     //get accessories list

     $(document).ready(function () {
        const carrier = $('.carrier_new .wcpa_field').text().trim();
        const deviceModel = $('#proName').val();
    
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'get_accessories',
                carrier: carrier,
                deviceModel: deviceModel
            },
            success: function(response) {
                if (response) {
                    $(".accordion_body").html(response);
                    $(".accordion_body").parent().addClass("acc_loaded");
                    $('.fluid-loader-container').hide();
                } else {
                    console.log("No accessories found.");
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", status, error);
                alert("There was an error loading the content.");
            }
        });
    });
    
}
function generate_total_cost_of_accessoties($){
    var selectedValues = [];
    var TotalAccessoriesPrice = 0;
    // Loop through all the selected checkboxes
    $('.mob_device:checked').each(function() {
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

export {TotalCostofAccessories};



let grabWpUserData = ($) => {

    let cuEmail = ajax_object?.currentUser?.data?.user_email || '';
    let cuName  = ajax_object?.currentUser?.data?.display_name || '';

    //console.log(cuEmail, cuName);

    // hide fields
   

    // wait until fields fully rendered
    setTimeout(() => {

        $(".requester_name_pa input")
            .val(cuName)
            .trigger("input")
            .trigger("change");

        $(".requester_email_pa input")
            .val(cuEmail)
            .trigger("input")
            .trigger("change");

             $(".requester_name_pa").hide();
            $(".requester_email_pa").hide();

        // console.log(
        //     $(".requester_name_pa input").val(),
        //     $(".requester_email_pa input").val()
        // );

    }, 500);

}

export { grabWpUserData };