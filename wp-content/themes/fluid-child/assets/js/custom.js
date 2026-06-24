var $ = jQuery;
var ajaxurl = ajax_object.ajaxurl;
import { LoadModule } from "./inc/helper.js";
LoadModule($);
/*
 *
 */

// jQuery(document).ready(function ($) {
//   console.log(ajax_object.currentUser);
// });

async function updateText() {
  await new Promise((resolve) => setTimeout(resolve, 1000)); // wait 2 seconds
  $(".fs_thread_name").text("Request Details");
}
// upgrade logic modification

jQuery(document).ready(function () {
  if ($("#ptype").length && $("#ptype").val() == "upgrade") {
    var isexpired = $("#isexpired").val();
    $(".isupgrade").hide();
    if (isexpired == 1) {
      $(".ediscount").show();
      const inputEl = $(".isupgrade input").val("Yes").get(0);
      inputEl.dispatchEvent(new Event("input", { bubbles: true }));
      inputEl.dispatchEvent(new Event("change", { bubbles: true }));
    } else {
      $(".ediscount").hide();
    }
  }

  //mobile no masking
  $(".wireless_mobile_number select option").each(function () {
    var val = $(this).val();
    if (val.length >= 4 && /^\d+$/.test(val)) {
      var masked = val.slice(0, -4).replace(/\d/g, "*") + val.slice(-4);
      $(this).attr("data-full", val).text(masked);
    }
  });
  // $(".lookupmobileno option").each(function () {
  //   var val = $(this).val();
  //   if (val.length >= 4 && /^\d+$/.test(val)) {
  //     var masked = val.slice(0, -4).replace(/\d/g, "*") + val.slice(-4);
  //     $(this).attr("data-full", val).text(masked);
  //   }
  // });

  function maskMobileNumber(number) {
    if (!number || number.length < 4) return number;
    return number.slice(0, -4).replace(/\d/g, "*") + number.slice(-4);
  }

  updateText();

  $(".showUpgradeRequest").hide();
  $(".showUpgradeRequest2").hide();

  /*
   *Populate International Roaming Plans and Long Distance Foridable Form Data
   * Added by apu
   */

  function getFirstNonEmptyValue(dataString) {
    return (
      dataString
        .split(",")
        .map((item) => item.trim()) // Remove spaces
        .find((item) => item.length > 0) || null
    ); // Return first valid value or null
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

  $(".employee-details").on("click", function (e) {
    e.preventDefault();
    // Collect data
    const email = $("#uemail").val();
    const emp_nonce_field = $("#emp_nonce_field").val();
    const proSku = $("#proSku").val();

    $.ajax({
      url: ajaxurl,
      type: "POST",

      dataType: "json",
      data: {
        action: "get_emp_details",
        email: email,
        emp_nonce_field: emp_nonce_field,
        proSku: proSku,
      },
      success: function (response) {
        console.log(response.data);

        if (response.success) {
          var data = response.data;

          // Check if data is empty or all values are blank
          if (
            $.isEmptyObject(data) ||
            Object.values(data).every((value) => value === "")
          ) {
            console.log("Response data is blank.");
            $(".showUpgradeRequest").show();
          }

          $("input[name='fname']").val(data.FirstName);
          $("input[name='lname']").val(data.LastName);
          $("input[name='current_cost_centre']").val(data.CostCentre);
          $("input[name='costCenter']").val(data.CostCentre);

          var ServiceType = data.ServiceType.split(",");
          //console.log(ServiceType);
          $("input[name='service_types']").val(ServiceType[0]);

          $("input[name='manager_fname']").val(data.ManagerFirstName);
          $("input[name='manager_lname']").val(data.ManagerLastName);
          $("input[name='manager_email']").val(data.ManagerEmailId);

          // Ppulate carrier  with first valid value
          let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
          let firstValidCarrier = carriers || "No Carrier Available";
          $("input[name='carrier_name']").val(firstValidCarrier);

          // poulate device model with first valid value
          let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
          let firstValidDeviceModel =
            deviceModels || "No Device Model Available";
          $("input[name='device_model']").val(firstValidDeviceModel);

          let carrierStatus = getFirstNonEmptyValue(data.CarrierStatus);
          let firstValidCarrierStatus = carrierStatus || "No Status Available";
          $("input[name='subscription_status']").val(firstValidCarrierStatus);

          // Clear and repopulate the Wireless Mobile Number dropdown
          let subscriptionDropdown = $("select[name='mobileNo']");
          subscriptionDropdown.empty(); // Clears all existing options

          let subscriptionNumbers = data.SubscriptionNumber.split(",");

          subscriptionNumbers.forEach(function (number) {
            subscriptionDropdown.append(
              `<option value="${number.trim()}">${number.trim()}</option>`,
            );
          });

          $("input[name='api_data']").val(
            JSON.stringify(
              filterJSON(data, [
                "WirelessCarrier",
                "DeviceModel",
                "CarrierStatus",
                "ServiceType",
              ]),
            ),
          );
        }
      },
    });
  });

  $(".lookup").on("click", function (e) {
    //alert('test');
    e.preventDefault();

    $(".employelookup_msg").hide();
    // Collect data
    let searchBy = $("#searchBy").val();
    let searchItem = $("#searchItem").val();

    // const email = $('#uemail').val();

    $.ajax({
      url: ajaxurl,
      type: "POST",

      dataType: "json",
      data: {
        action: "form_get_lookup_data",
        searchBy: searchBy,
        searchItem: searchItem,
      },
      success: function (response) {
        console.log(response.data);

        if (response.success) {
          var data = response.data;
          var index = 0;

          let dataUId = data.EmployeeId;
          let dataEmail = data.EmailAddress;
          let dataMobile = data.SubscriptionNumber;

          if (
            $.isEmptyObject(data) ||
            Object.values(data).every((value) => value === "" || ( dataUId == "" && dataMobile == ""))
          ) {
           // console.log("Response data is blank.");
            //$(".showUpgradeRequest").show();
            if(searchBy == 'email'){
              $(".employelookup_msg").text("Unable to find information for the Employee ID entered, we can not proceed with this request.");
            } else if(searchBy == 'mobileNumber'){
              $(".employelookup_msg").text("Unable to find information for the Phone Number entered, we can not proceed with this request.");
            } else{
              $(".employelookup_msg").text("Unable to find information for the search criteria entered, we can not proceed with this request.");
            }
            $(".employelookup_msg").show();
          } else {
            $(".employelookup_msg").hide();
            //$(".showUpgradeRequest").hide();
          }

         

          //console.log(dataUId, dataEmail);

          

          // Fill form fields

          $("input[name='fname']").val(data.FirstName);
          $("input[name='lname']").val(data.LastName);
          $("input[name='email_address']").val(data.EmailAddress);

          $("input[name='current_cost_centre']").val(data.CostCentre);

          $("input[name='upgradeStat']").val("No");

          // Ppulate carrier  with first valid value
          let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
          let firstValidCarrier = carriers || "No Carrier Available";
          $("input[name='carrier_name']").val(firstValidCarrier);

          // poulate device model with first valid value
          //  let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
          //  let firstValidDeviceModel = deviceModels || "No Device Model Available";

          let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
          let firstValidDeviceModel =
            deviceModels || "No Device Model Available";
          $("input[name='device_model']").val(firstValidDeviceModel);

          let carrierStatus = getFirstNonEmptyValue(data.CarrierStatus);
          let firstValidCarrierStatus = carrierStatus || "No Status Available";
          $("input[name='carrier_status']").val(firstValidCarrierStatus);

          // Display User ID For Lookup  via Mobile  Number

          $("input[name='user_id']").val(data.EmployeeId);

          $("#userIdDiv").css("display", "block");
          // Populate the Wireless Mobile Number dropdown
          let subscriptionDropdown = $("select[name='mopbileNo']");
          subscriptionDropdown.empty(); // Clear existing options

          let subscriptionNumbers = data.SubscriptionNumber.split(",");

          /* subscriptionNumbers.forEach(function (number) {
                        subscriptionDropdown.append(`<option value="${number.trim()}">${number.trim()}</option>`);
                    }); */

          subscriptionNumbers.forEach(function (number) {
            let trimmed = number.trim();
            let masked = maskMobileNumber(trimmed);
            subscriptionDropdown.append(
              `<option value="${trimmed}" data-full="${trimmed}">${trimmed}</option>`,
            );
          });

          var ContractExpirationDate = data.ContractExpirationDate.split(",");
          console.log(ContractExpirationDate[index], "test");

          // Populate Subscription status with first valid value
          let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
          let firstValidSubscriptionStatus = subscriptionStatus || "";
          $(".subscription_status input").val(firstValidSubscriptionStatus);

          if (
            ContractExpirationDate[index] != " " ||
            ContractExpirationDate[index] != "" ||
            ContractExpirationDate[index] != null ||
            ContractExpirationDate[index] != undefined
          ) {
            let dateStr = ContractExpirationDate[index].trim();
            // Remove time part
            let cleanDateStr =
              dateStr.split(" ")[0] +
              " " +
              dateStr.split(" ")[1] +
              " " +
              dateStr.split(" ")[2];
            // or more simply:
            cleanDateStr = dateStr.substring(0, 11);

            let date = new Date(cleanDateStr);

            // Format to "Nov 13 2019"
            let options = { year: "numeric", month: "short", day: "numeric" };
            let formattedDate = date
              .toLocaleDateString("en-US", options)
              .replace(",", "");

            console.log(formattedDate, ContractExpirationDate[index]);
            if (formattedDate != "Invalid Date") {
              $("input[name='endDate']").val(formattedDate);
            } else {
              $("input[name='endDate']").val("");
            }

            checkEligibility(ContractExpirationDate[index]);
          } else {
            $("input[name='endDate']").val("");
            $("input[name='upgradeStat']").val("Yes");
          }

          $("input[name='api_data']").val(
            JSON.stringify(
              filterJSON(data, [
                "WirelessCarrier",
                "DeviceModel",
                "CarrierStatus",
                "LOSCostCentre",
                "ContractExpirationDate",
              ]),
            ),
          );
        }
      },
    });
  });

  $(document).on("change", 'select[name="searchBy"]', function () {
    $("input[name='searchItem']").val("");
  });

  $(document).on("change", 'select[name="mopbileNo"]', function () {
    var subscriptionNumber = $(this).val();
    var index = $(this).find("option:selected").index();

    

    var otherData = $("input[name='api_data']").val();
    console.log(otherData);
    var parseOtherData = JSON.parse(otherData);

    // var CarrierStatus = parseOtherData.CarrierStatus.split(",");
    // var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
    // var DeviceModel = parseOtherData.DeviceModel.split(",");
    // var losCostCentre = parseOtherData.LOSCostCentre.split(",");

    var CarrierStatus = (parseOtherData.CarrierStatus || "").split(",");
    var WirelessCarrier = (parseOtherData.WirelessCarrier || "").split(",");
    var DeviceModel = (parseOtherData.DeviceModel || "").split(",");
    var losCostCentre = (parseOtherData.LOSCostCentre || "").split(",");

    var ContractExpirationDate =
      parseOtherData.ContractExpirationDate.split(",");
    console.log(ContractExpirationDate[index]);

    //let redirectUrlsObj = $("#redirectUrlsObj").val();
    // let redirectUrls = JSON.parse(redirectUrlsObj);
    // let redirectUrl = redirectUrls[WirelessCarrier[index]];
    // console.log(redirectUrl, 'redirectUrl');

    // now update relative fields
    $("input[name='carrier_name']").val(WirelessCarrier[index]);
    $("input[name='device_model']").val(DeviceModel[index]);
    $("input[name='carrier_status']").val(CarrierStatus[index]);
    $("input[name='gl_code']").val(losCostCentre[index]);

    // $('a.upgradeUrl').attr('href', redirectUrl);
    if (ContractExpirationDate[index] != "") {
      let rawDate = ContractExpirationDate[index];
      let dateObj = new Date(rawDate);

      let day = dateObj.getDate();
      let month = dateObj.toLocaleString("default", { month: "long" });
      let year = dateObj.getFullYear();
      let formattedDate = `${day} ${month}, ${year}`;

      if (formattedDate != "Invalid Date") {
        $("input[name='endDate']").val(formattedDate);
      } else {
        $("input[name='endDate']").val("");
      }
      checkEligibility(ContractExpirationDate[index]);
    } else {
      $("input[name='endDate']").val("");
      $("input[name='upgradeStat']").val("Yes");
    }
  });

  // Function to add suffixes (st, nd, rd, th)
  function getOrdinalSuffix(day) {
    if (day > 3 && day < 21) return day + "th"; // Special case for 11th to 13th
    switch (day % 10) {
      case 1:
        return day + "st";
      case 2:
        return day + "nd";
      case 3:
        return day + "rd";
      default:
        return day + "th";
    }
  }

  function convertToDateOnlyOriginalFormat(dateString) {
    dateString = dateString.replace(/\s/g, ",");
    dateString = dateString.replace(/,,/g, ",");
    dateString = dateString.replace(/,/g, " ");

    const date = new Date(dateString);

    // if (isNaN(date.getTime())) {
    //     return "Invalid Date";
    // }

    const parts = dateString.split(" ");
    if (parts.length >= 3) {
      return `${parts[0]} ${parts[1]} ${parts[2]}`;
    } else {
      return "Invalid Date";
    }
  }

  function checkEligibility(ContractExpirationDate) {
    var contractExpirationDate = new Date(ContractExpirationDate);

    if (contractExpirationDate == "Invalid Date") {
      // If the date is invalid, try to parse it differently
      contractExpirationDate = new Date(
        convertToDateOnlyOriginalFormat(ContractExpirationDate),
      );
    }
    var currentDate = new Date();

    if (currentDate <= contractExpirationDate) {
      $("input[name='upgradeStat']").val("No");
    } else {
      $("input[name='upgradeStat']").val("Yes");
    }
  }

  $(document).on("change", ".product-sim-country select", function () {
    var country = $(this).val();
    var $select = $("#field_eghof");
    $select.empty();
    $select.append('<option value="">Loading States...</option>');
    $.ajax({
      url: ajaxurl,
      type: "POST",
      dataType: "json",
      data: {
        action: "get_state_info",
        country: country,
      },
      success: function (response) {
        console.log(response);
        /* if (typeof response === "string") {
                    response = JSON.parse(response);
                } */
        $select.empty();
        $select.append('<option value="">Select a state</option>');
        response.forEach(function (item) {
          $select.append(
            '<option value="' + item.State + '">' + item.State + "</option>",
          );
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error:", status, error);
        alert("There was an error loading the content.");
      },
    });
  });

  $(document).on("change", "#field_eghof", function () {
    var state = $(this).val();
    var $select = $("#field_bqb7s");
    $select.empty();
    $select.append('<option value="">Loading Cities.. </option>');
    $.ajax({
      url: ajaxurl,
      type: "POST",
      dataType: "json",
      data: {
        action: "get_city_info",
        state: state,
      },
      success: function (response) {
        console.log(response);
        /* if (typeof response === "string") {
                    response = JSON.parse(response);
                } */
        $select.empty();
        $select.append('<option value="">Select a City</option>');
        response.forEach(function (item) {
          $select.append(
            '<option value="' + item.City + '">' + item.City + "</option>",
          );
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error:", status, error);
        alert("There was an error loading the content.");
      },
    });
  });

  $(document).on("change", "#field_bqb7s", function () {
    var city = $(this).val();
    var $select = $("#field_2net9");
    $select.empty();
    $select.append('<option value="">Loading Addresses.. </option>');
    $.ajax({
      url: ajaxurl,
      type: "POST",
      dataType: "json",
      data: {
        action: "get_address_info",
        city: city,
      },
      success: function (response) {
        console.log(response);
        /* if (typeof response === "string") {
                    response = JSON.parse(response);
                } */
        $select.empty();
        $select.append('<option value="">Select an Address</option>');
        response.forEach(function (item) {
          $select.append(
            '<option value="' +
              item.Address +
              '">' +
              item.Address +
              "</option>",
          );
        });
      },
      error: function (xhr, status, error) {
        console.error("AJAX error:", status, error);
        alert("There was an error loading the content.");
      },
    });
  });

  $(document).on("change", "#field_2net9", function () {
    var address = $(this).val();
    $("#field_ykhym").val("");
    $("#field_srf7z").val("");
    $.ajax({
      url: ajaxurl,
      type: "POST",
      dataType: "json",
      data: {
        action: "get_GLCode_info",
        address: address,
      },
      success: function (response) {
        console.log(response);
        $("#field_ykhym").val(response.GLCode);
        $("#field_srf7z").val(response.SiteCode);
      },
      error: function (xhr, status, error) {
        console.error("AJAX error:", status, error);
        alert("There was an error loading the content.");
      },
    });
  });
  //port popup
  $(".port-personal").on("click", function (e) {
    e.preventDefault();
    const categoryId = $(this).attr("data-term");
    $(".port-personal-popup").show().addClass("modal-open");
    $(".pop-up-content-wrap").html("");
    $('input[name="order_for_port"][value="self"]').prop("checked", true);
    if ($('input[name="order_for_port"]:checked').val()) {
      var ordefor = $('input[name="order_for_port"]:checked').val();
      if (ordefor == "self") {
        var email = $('input[name="myemailport"]').val();
        var userRole = $('input[name="userRole"]').val();
        var country = $('input[name="userCountry"]').val();

        if(email == undefined || email == '' || email == null){

          $(".pop-up-content-wrap").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiUser-not-found'> User not found, please enter another ID.</h2>`);
            
            return;
        }

        if(country == undefined || country == '' || country == null){

          $(".pop-up-content-wrap").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiuser-not-found'> Country not found, please enter another ID.</h2>`);
          
            return;
        }




        $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');
        $.ajax({
          url: ajaxurl,
          type: "POST",
          data: {
            action: "get_category_logo",
            categoryId: categoryId,
            email: email,
            userRole: userRole,
            country: country,
          },
          success: function (response) {
            if (response) {
              $(".pop-up-content-wrap").html(response);
              // $(".new-device-popup").show().addClass('modal-open');
            } else {
              alert("No content found for this category.");
            }
          },
          error: function (xhr, status, error) {
            console.error("AJAX error:", status, error);
            alert("There was an error loading the content.");
          },
        });
      }
    }
    $('input[name="order_for_port"]').on("change", function () {
      var ordefor = $(this).val();
      var email = "";
      var userRole = "";
      $(".pop-up-content-wrap").html("");
      $(".otheremailport").val("");
      const categoryId = $(".categoryId").val();
      if (ordefor == "self") {
        $(".otherblock").hide();
        $(".Selfblock").show();
        email = $(".myemailport").val();
        userRole = $('input[name="userRole"]').val();
        $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');
        $.ajax({
          url: ajaxurl,
          type: "POST",
          data: {
            action: "get_category_logo",
            categoryId: categoryId,
            email: email,
            userRole: userRole,
            country: country,
          },
          success: function (response) {
            if (response) {
              $(".pop-up-content-wrap").html(response);
            } else {
              alert("No content found for this category.");
            }
          },
          error: function (xhr, status, error) {
            console.error("AJAX error:", status, error);
            alert("There was an error loading the content.");
          },
        });
      } else {
        $(".otherblock").show();
        $(".Selfblock").hide();
        $(".pop-up-content-wrap").html("");
      }
    });
  });
  //new popup
  $('input[name="order_for_new"]').on("change", function () {
    var ordefor = $(this).val();
    var email = "";
    var userRole = "";
    var country = "";
    $(".pop-up-content-wrap").html("");
    $(".otheremail_new").val("");
    const categoryId = $(".categoryId").val();
    if (ordefor == "self") {
      $(".otherblock").hide();
      $(".Selfblock").show();
      email = $(".myemail").val();
      userRole = $('input[name="userRole"]').val();
      country = $('input[name="userCountry"]').val();  
      $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');
      $.ajax({
        url: ajaxurl,
        type: "POST",
        data: {
          action: "get_category_logo",
          categoryId: categoryId,
          email: email,
          userRole: userRole,
          country: country,
        },
        success: function (response) {
          if (response) {
            $(".pop-up-content-wrap").html(response);
          } else {
            alert("No content found for this category.");
          }
        },
        error: function (xhr, status, error) {
          console.error("AJAX error:", status, error);
          alert("There was an error loading the content.");
        },
      });
    } else {
      $(".otherblock").show();
      $(".Selfblock").hide();
      $(".pop-up-content-wrap").html("");
    }
  });
});

$(".new-device").on("click", function (e) {
  e.preventDefault();
  const categoryId = $(this).attr("data-term");
  $(".new-device-popup").show().addClass("modal-open");
  $(".pop-up-content-wrap").html("");
  $('input[name="order_for_new"][value="self"]').prop("checked", true);
  if ($('input[name="order_for_new"]:checked').val()) {
    var ordefor = $('input[name="order_for_new"]:checked').val();
    if (ordefor == "self") {

      var email = $('input[name="email"]').val();
      var userRole = $('input[name="userRole"]').val();
      var country = $('input[name="userCountry"]').val();

      if(email == undefined || email == '' || email == null){

         $(".pop-up-content-wrap").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiUser-not-found'> User not found, please enter another ID.</h2>`);
         return;
      }

      if(country == undefined || country == '' || country == null){

         $(".pop-up-content-wrap").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiuser-not-found'> Country not found, please enter another ID.</h2>`);
         return;
      }

      $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');

      $.ajax({
        url: ajaxurl,
        type: "POST",
        data: {
          action: "get_category_logo",
          categoryId: categoryId,
          email: email,
          userRole: userRole,
          country: country,
        },
        success: function (response) {
          if (response) {
            $(".pop-up-content-wrap").html(response);
            // $(".new-device-popup").show().addClass('modal-open');
          } else {
            alert("No content found for this category.");
          }
        },
        error: function (xhr, status, error) {
          console.error("AJAX error:", status, error);
          alert("There was an error loading the content.");
        },
      });
    }
  }
  $('input[name="order_for_new"]').on("change", function () {
    var ordefor = $(this).val();
    var email = "";
    var userRole = "";
    $(".pop-up-content-wrap").html("");
    $(".otheremail").val("");
    const categoryId = $(".categoryId").val();
    if (ordefor == "self") {
      $(".otherblock").hide();
      $(".Selfblock").show();
      email = $(".myemail").val();
      userRole = $('input[name="userRole"]').val();
      $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');
      $.ajax({
        url: ajaxurl,
        type: "POST",
        data: {
          action: "get_category_logo",
          categoryId: categoryId,
          email: email,
          userRole: userRole,
          country: country,
        },
        success: function (response) {
          if (response) {
            $(".pop-up-content-wrap").html(response);
          } else {
            alert("No content found for this category.");
          }
        },
        error: function (xhr, status, error) {
          console.error("AJAX error:", status, error);
          alert("There was an error loading the content.");
        },
      });
    } else {
      $(".otherblock").show();
      $(".Selfblock").hide();
      $(".pop-up-content-wrap").html("");
    }
  });
});

$(".otheremail").on("input", function () {
  $(".pop-up-content-wrap").html("");
});

$(".otherlookup").on("click", function (e) {
  e.preventDefault();
  const email = $(".otheremail").val();
  const categoryId = $(".categoryId").val();
  console.log(email + categoryId);
  $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "product_get_data",
      email: email,
      categoryId: categoryId,
    },
    success: function (response) {
      console.log('response: ',response);
      if (response) {
        $(".pop-up-content-wrap").html(response);
      } else {
        alert("No content found for this category.");
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});
$(".otheremailport").on("input", function () {
  $(".pop-up-content-wrap").html("");
});
$(".otherlookupport").on("click", function (e) {
  e.preventDefault();
  const emailPort = $(".otheremailport").val();
  const categoryIdPort = $(".categoryIdPort").val();
  console.log(emailPort + categoryIdPort);
  $(".pop-up-content-wrap").html('<div class="loading">Loading...</div>');
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "product_get_data",
      emailPort: emailPort,
      categoryIdPort: categoryIdPort,
    },
    success: function (response) {
      console.log(response.data);
      if (response) {
        $(".pop-up-content-wrap").html(response);
      } else {
        alert("No content found for this category.");
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$('input[name="upgrade_order_for"]').on("change", function () {
  var selectedValue = $(this).val();
  console.log(selectedValue, "selectedValue");
  if (selectedValue === "myself") {
    $("#upgrade_user_email_sec").show();
    $("#upgrade_emp_email_sec").hide();
    $(".upgrade-device-content").show();

    $("#upgrade_emp_email").val("");
    const categoryId = $(this).attr("data-term");
    const email = $(this).data("user-email");
    const country = $(this).data("country");

    populateUpgradePopup(email, categoryId, country);
  } else if (selectedValue === "someone_else") {
    $("#upgrade_user_email_sec").hide();
    $("#upgrade_emp_email_sec").show();
    $(".upgrade-device-content").hide();
  }
});
//change function
$('input[name="change_order_for"]').on("change", function () {
  var selectedValue = $(this).val();
  console.log(selectedValue, "selectedValue");
  if (selectedValue === "change_myself") {
    $("#change_user_email_sec").show();
    $("#change_emp_email_sec").hide();
    $(".change-device-content").show();
    $(".change-carrier-content").show();
    

    $("#change_emp_email").val("");
    const categoryId = $(this).attr("data-term");
    const email = $(this).data("user-email");
    const country = $(this).data("country");

    populateChangePopup(email, categoryId, country);
  } else if (selectedValue === "change_someone_else") {
    console.log('change_someone_else');
    $("#change_user_email_sec").hide();
    $("#change_emp_email_sec").show();
    $(".change-device-content").hide();
    $(".change-carrier-content").hide();
  }
});

function populateUpgradePopup(email, categoryId, country) {
  //$(".upgrade-device-popup").show().addClass('modal-open');
  console.log(email+'-'+categoryId+'-'+country);
  $(".upgrade-device-content").show();
  $(".upgrade-device-content").html('<div class="loading">Loading...</div>');

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      console.log(response.data);
      let html = "";

      if (response.success) {
        var data = response.data;
        console.log(data);

        console.log(data.SubscriptionNumber);



        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }

        let subscriptionNumberArray = data.SubscriptionNumber
      
        if(subscriptionNumberArray == undefined || subscriptionNumberArray == '' || subscriptionNumberArray == null || subscriptionNumberArray == ' '){

          $(".upgrade-device-content").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%; margin: 50px  auto !important;' class='apiUser-not-found'> No phone number found for the entered ID.</h2>`);
            
            return;
        }


        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        let carriers = data.WirelessCarrier.split(",");
        let devicemodel = data.DeviceModel.split(",");

        let contractExpirationDate = data.ContractExpirationDate.split(",");
        // var urole = urole;
        // dummy data
        //let subscriptionNumbers = ['1234567890', '0987654321'];
        //let carriers = ['Rogers Wireless', 'AT&T'];

        console.log(subscriptionNumbers, "subscriptionNumbers");
        console.log(carriers, "carriers");
        console.log(contractExpirationDate, "contractExpirationDate");
        // Create a Set from the array to automatically remove duplicates
        //const uniqueSubscriptions = [...new Set(subscriptionNumbers)];
        //const uniqueCarriers = [...new Set(carriers)];
        //const uniqueCarriers = carriers;
        // Populate the dropdown with unique subscription numbers

        // check if subscriptionNumbers is empty
        if (subscriptionNumbers.length > 0) {
          let numberOptions = "";
          let carrierOptions = "";
          subscriptionNumbers.forEach(function (number, index) {
            let trimmed = number.trim();
            let masked = '';
             if (!trimmed || trimmed.length < 4) {
                masked =  trimmed;
              } else {
                masked =  (
                  trimmed.slice(0, -4).replace(/\d/g, "*") + trimmed.slice(-4)
                );
              }

           // let masked = maskMobileNumber(trimmed);
            numberOptions += `<option value="${carriers[index].trim()}" data-mnumber="${trimmed}" data-device="${devicemodel[index].trim()}" data-upgrade-eligibility-date="${contractExpirationDate[index].trim()}">${trimmed}</option>`;
          });

          html += `
                        <div class="upgrade-device-phn-carrier">
                            <div class="upgrade-device-phn-carrier-inner">
                                <label for="UpgradeMopbileNo">Select Current Wireless Mobile Number</label>
                                <select name="UpgradeMopbileNo" id="UpgradeMopbileNo" data-urole = "">
                                    <option value="">Select a Subscription</option>
                                    ${numberOptions}
                                </select>
                                <div class="dcontainer" style="display:none">
                                <div><label for="current_device_model">Device Model</label>
                                <input type="text" value="" readonly class="devicemodel" /></div>
                                 <div><label for="current_carrier">Carrier</label>
                                <input type="text" value="" readonly class="carrier" /></div>
                                 <div><label for="current_upgrade_eligibility_date">Upgrade Eligibility Date</label>
                                <input type="text" value="" readonly class="upgrade-eligibility-date" /></div>
                                </div>
                            </div>
                            <div class="botbottom upgrade-device-phn-carrier-inner UpgradewirelessCarrierSection" style = "display: none; text-align:center; margin:30px 0"> 
								<a id="upgrade_carrier_redirect_button" class="button updatenext" href="#" >Next</a> 	
							</div>                            
                        </div>`;

          $(".upgrade-device-content").html(html);
        }
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        // Ppulate carrier  with first valid value
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
}
//populate change popup
//
function populateChangePopup(email, categoryId, country) {
  //$(".upgrade-device-popup").show().addClass('modal-open');
  $(".change-carrier-content").show();
  $(".change-carrier-content").html('<div class="loading">Loading...</div>');

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      console.log(response.data);
      let html = "";

      if (response.success) {
        var data = response.data;
        console.log(data);

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }


                let subscriptionNumberArray = data.SubscriptionNumber
      
        
        if(subscriptionNumberArray == undefined || subscriptionNumberArray == '' || subscriptionNumberArray == null || subscriptionNumberArray == ' '){

          $(".change-carrier-content").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%; margin: 50px  auto !important;' class='apiUser-not-found'> No phone number found for the entered ID.</h2>`);
            
            return;
        }

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        let carriers = data.WirelessCarrier.split(",");
        let devicemodel = data.DeviceModel.split(",");

        let contractExpirationDate = data.ContractExpirationDate.split(",");
        // var urole = urole;
        // dummy data
        //let subscriptionNumbers = ['1234567890', '0987654321'];
        //let carriers = ['Rogers Wireless', 'AT&T'];

        console.log(subscriptionNumbers, "subscriptionNumbers");
        console.log(carriers, "carriers");
        console.log(contractExpirationDate, "contractExpirationDate");
        // Create a Set from the array to automatically remove duplicates
        //const uniqueSubscriptions = [...new Set(subscriptionNumbers)];
        //const uniqueCarriers = [...new Set(carriers)];
        //const uniqueCarriers = carriers;
        // Populate the dropdown with unique subscription numbers

        // check if subscriptionNumbers is empty
        if (subscriptionNumbers.length > 0) {
          let numberOptions = "";
          let carrierOptions = "";
          subscriptionNumbers.forEach(function (number, index) {
            let trimmed = number.trim();
            let masked = '';
             if (!trimmed || trimmed.length < 4) {
                masked =  trimmed;
              } else {
                masked =  (
                  trimmed.slice(0, -4).replace(/\d/g, "*") + trimmed.slice(-4)
                );
              }
            numberOptions += `<option value="${carriers[index].trim()}" data-mnumber="${trimmed}" data-device="${devicemodel[index].trim()}" data-upgrade-eligibility-date="${contractExpirationDate[index].trim()}">${trimmed}</option>`;
          });

          html += `
                        <div class="change-carrier-phn-carrier">
                            <div class="change-carrier-phn-carrier-inner">
                                <label for="ChangeMopbileNo">Select Current Wireless Mobile Number</label>
                                <select name="ChangeMopbileNo" id="ChangeMopbileNo" data-urole = "">
                                    <option value="">Select a Subscription</option>
                                    ${numberOptions}
                                </select>
                                <div class="dcontainer" style="display:none;">
                                <div><label for="current_device_model">Device Model</label>
                                <input type="text" value="" readonly class="devicemodel" /></div>
                                 <div><label for="current_carrier">Carrier</label>
                                <input type="text" value="" readonly class="carrier" /></div>
                                 <div><label for="current_upgrade_eligibility_date">Upgrade Eligibility Date</label>
                                <input type="text" value="" readonly class="upgrade-eligibility-date" /></div>
                                </div>
                            </div>
                            <div class="botbottom change-carrier-phn-carrier-inner ChangewirelessCarrierSection" style = "display: none; text-align:center; margin:30px 0"> 
							<h3>Please select carrier </h3>
								<a class="" href="#" id="change_carrier_redirect_button" style="display:inline-block"><img class="changecarrierimg" src=""></a>
							</div>                            
                        </div>`;

          $(".change-carrier-content").html(html);
        }
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        // Ppulate carrier  with first valid value
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
}

$(".upgrade-device").on("click", function (e) {
  e.preventDefault();
  $("#upgrade_emp_email").val("");
  const categoryId = $(this).data("term");
  const email = $(this).data("user-email");
  const country = $(this).data("country");
  //  var userRole = $(this).data("role");

  populateUpgradePopup(email, categoryId, country);
});
//change carrier
$(".change-carrier").on("click", function (e) {
  e.preventDefault();
  $("#change_emp_email").val("");
  const categoryId = $(this).data("term");
  const email = $(this).data("user-email");
  const country = $(this).data("country");
  //  var userRole = $(this).data("role");

  populateChangePopup(email, categoryId, country);
});

$(".upgrade-device-popup").hide();
$(".upgrade-device").click(function () {
  $(".upgrade-device-popup").show();
  $(".upgrade-device-popup").addClass("modal-open");
});

//change carrier
$(".change-carrier-popup").hide();
$(".change-carrier").click(function () {
  $(".change-carrier-popup").show();
  $(".change-carrier-popup").addClass("modal-open");
});

$(document).on(
  "change",
  'select[name="UpgradeMopbileNo"]',
  function get_category_logo() {
    //upgrade logic
    // Listen for changes on the mobile number select box
    // (Change to '.UpgradeMopbileNo' if it uses a class instead of an ID)

    console.log("here");
    // 1. Get today's date and strip the time for an accurate comparison
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    // 2. Grab the value from the eligibility date input
    var eligibilityDateVal = $(this)
      .find("option:selected")
      .data("upgrade-eligibility-date");
    var userRole = $("#userRole").val();
    console.log(userRole);
    //var eligibilityDateVal = $(".upgrade-eligibility-date").val();
    console.log(today + "--" + eligibilityDateVal);

    // Remove any existing alert first to prevent duplicates on repeated changes
    $(".eligibility-alert").remove();

    if (eligibilityDateVal) {
      var eligibilityDate = new Date(eligibilityDateVal);
      eligibilityDate.setHours(0, 0, 0, 0);

      // 3. Condition: Today's date is LESS THAN the eligibility date
      if (today < eligibilityDate && userRole != "Client Admin") {
        // Hide the carrier section
        $(".UpgradewirelessCarrierSection").hide();
        $("#upgrade_carrier_redirect_button").hide();

        // The URL extracted from your image
        var targetUrl =
          "https://helplocity.paylocity.com/helplocity?id=sc_cat_item&sys_id=359e750d47dd021054bdd665d36d4326&....";

        // Construct the bold red alert
        var alertHtml = `
                    <div class="eligibility-alert" style="color: red; font-weight: bold; margin: 15px 0;">
                        *Your device is not eligible to be replaced. If it is broken, 
                        submit a request to <a href="${targetUrl}" target="_blank" style="color: red; text-decoration: underline;">this link</a>
                    </div>
                `;

        // Display the alert right before the hidden section
        $(".UpgradewirelessCarrierSection").before(alertHtml);
  
      } else {
        console.log("today > eligibilityDate");
        // If today is equal to or greater than the eligibility date, reset the form state
        $(".UpgradewirelessCarrierSection").show();
        $("#upgrade_carrier_redirect_button").show();
      }
    } else {
      // Fallback: If no date value exists, ensure the section remains visible
      $(".UpgradewirelessCarrierSection").show();
    }

    var subscriptionNumber = $(this).val();
    $(".dcontainer").hide();
    $(".devicemodel").val("");
    var mobilenumber = $(this).find("option:selected").data("mnumber");
    var index = $(this).find("option:selected").index();
    var carrierName = $(this).val();
    var devicemodel = $(this).find("option:selected").data("device");
    console.log(devicemodel);
    $(".dcontainer").show();
    $(".devicemodel").val(devicemodel);
    $(".carrier").val(carrierName);
    $(".upgrade-eligibility-date").val(
      $(this).find("option:selected").data("upgrade-eligibility-date"),
    );
    // var userRole = $(this).data('urole');
    let redirectUrlsObj = $("#redirectUrlsObj").val();
    $.ajax({
      url: ajaxurl,
      type: "POST",
      data: {
        action: "store_mobile_number",
        orderfor_mobile: mobilenumber,
      },
      success: function (response) {},
    });

    var nextAnchorBtn = $(this)
      .closest(".upgrade-device-phn-carrier")
      .find('a[id="upgrade_carrier_redirect_button"]');

    let redirectUrls = JSON.parse(redirectUrlsObj);
    let redirectUrl = redirectUrls[carrierName];
    nextAnchorBtn.attr("href", redirectUrl);
    $(".UpgradewirelessCarrierSection").show();
  },
);

$("#upgrade_continue_button").on("click", function (e) {
  e.preventDefault();
  const categoryId = $(this).attr("data-term");
  const email = $("#upgrade_emp_email").val();

  $(".upgrade-device-content").show();
  if (email == "") {
    $(".upgrade-device-content").html(
      '<div style="text-align:center"><h6>Please Enter Email Address</h6></div>',
    );
  } else {
    $(".upgrade-device-content").html('<div class="loading">Loading...</div>');
    $.ajax({
      url: ajaxurl,
      type: "POST",
      data: {
        action: "form_get_data",
        email,
        orderfor: "other",
      },
      success: function (response) {
        console.log(response.data);
        let html = "";

        if (response.success) {
          var data = response.data;

          if (
            $.isEmptyObject(data) ||
            Object.values(data).every((value) => value === "")
          ) {
            console.log("Response data is blank.");
            $(".showUpgradeRequest").show();
          } else {
            $(".showUpgradeRequest").hide();
          }

                  let subscriptionNumberArray = data.SubscriptionNumber
      
       
        if(subscriptionNumberArray == undefined || subscriptionNumberArray == '' || subscriptionNumberArray == null || subscriptionNumberArray == ' '){

        $(".upgrade-device-content").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%; margin: 50px  auto !important;' class='apiUser-not-found'> No phone number found for the entered ID.</h2>`);
                  
                  return;
              }

          let subscriptionNumbers = data.SubscriptionNumber.split(",");
          let carriers = data.WirelessCarrier.split(",");
          let devicemodel = data.DeviceModel.split(",");
          let contractExpirationDate = data.ContractExpirationDate.split(",");
          //var urole = data.userRole;
          // dummy data
          //let subscriptionNumbers = ['1234567890', '0987654321'];
          //let carriers = ['Rogers Wireless', 'AT&T'];

          console.log(subscriptionNumbers, "subscriptionNumbers");
          console.log(carriers, "carriers");
          console.log(contractExpirationDate, "contractExpirationDate");
          // Create a Set from the array to automatically remove duplicates
          //const uniqueSubscriptions = [...new Set(subscriptionNumbers)];
          //const uniqueCarriers = [...new Set(carriers)];
          //const uniqueCarriers = carriers;
          // Populate the dropdown with unique subscription numbers

          // check if subscriptionNumbers is empty
          if (subscriptionNumbers.length > 0) {
            let numberOptions = "";
            let carrierOptions = "";

            // create dropdown options , its label with subscription number and option value with carr
            subscriptionNumbers.forEach(function (number, index) {
              let trimmed = number.trim();
             // let masked = maskMobileNumber(trimmed);
               let masked = '';
             if (!trimmed || trimmed.length < 4) {
                masked =  trimmed;
              } else {
                masked =  (
                  trimmed.slice(0, -4).replace(/\d/g, "*") + trimmed.slice(-4)
                );
              }
              numberOptions += `<option value="${carriers[index].trim()}" data-mnumber="${trimmed}" data-device="${devicemodel[index].trim()}" data-upgrade-eligibility-date="${contractExpirationDate[index].trim()}">${trimmed}</option>`;
            });

            html += `<h6>Please select the subscription number that you wish to upgrade</h6>
                            <div class="upgrade-device-phn-carrier">
                                <div class="upgrade-device-phn-carrier-inner">
                                    <label for="UpgradeMopbileNo">Mobile Number</label>
                                    <select name="UpgradeMopbileNo" id="UpgradeMopbileNo" data-urole = "">
                                        <option value="">Select a Subscription</option>
                                        ${numberOptions}
                                    </select>
                                    <div class="dcontainer" style="display:none">
                                     <div><label for="current_device_model">Device Model</label>
                                     <input type="text" value="" readonly class="devicemodel" /></div>
                                     <div><label for="current_carrier">Carrier</label>
                                    <input type="text" value="" readonly class="carrier" /></div>
                                   <div> <label for="current_upgrade_eligibility_date">Upgrade Eligibility Date</label>
                                    <input type="text" value="" readonly class="upgrade-eligibility-date" /></div>
                                    </div>
                                </div>
                                <div class="upgrade-device-phn-carrier-inner UpgradewirelessCarrierSection" style="display: none; text-align:center">
                                    <a class="button" href="#" id="upgrade_carrier_redirect_button" style="display:inline-block">NEXT</a>
                                </div>
                            </div>`;

            $(".upgrade-device-content").html(html);
          } else {
            $(".upgrade-device-content").html(
              "<p>No subscriptions found for this user.</p>",
            );
          }
          //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

          // Ppulate carrier  with first valid value
        }
      },
      error: function (err) {
        console.log(err);
      },
    });
  }
});

//change carrier changes
$(document).on(
  "change",
  'select[name="ChangeMopbileNo"]',
  function get_category_logo() {
    //upgrade logic
    // Listen for changes on the mobile number select box
    // (Change to '.UpgradeMopbileNo' if it uses a class instead of an ID)

    console.log("here");
    // 1. Get today's date and strip the time for an accurate comparison
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    // 2. Grab the value from the eligibility date input
    var eligibilityDateVal = $(this)
      .find("option:selected")
      .data("upgrade-eligibility-date");
    //var eligibilityDateVal = $(".upgrade-eligibility-date").val();
    console.log(today + "--" + eligibilityDateVal);

    // Remove any existing alert first to prevent duplicates on repeated changes
    $(".eligibility-alert").remove();

    if (eligibilityDateVal) {
      var eligibilityDate = new Date(eligibilityDateVal);
      eligibilityDate.setHours(0, 0, 0, 0);

      // 3. Condition: Today's date is LESS THAN the eligibility date
      // if (today < eligibilityDate) {
      //   // Hide the carrier section
      //   $(".ChangeWirelessCarrierSection").hide();
      //   $("#change_carrier_redirect_button").hide();

        // The URL extracted from your image
        // var targetUrl =
        //   "https://helplocity.paylocity.com/helplocity?id=sc_cat_item&sys_id=359e750d47dd021054bdd665d36d4326&....";

        // Construct the bold red alert
        // var alertHtml = `
        //             <div class="eligibility-alert" style="color: red; font-weight: bold; margin: 15px 0;">
        //                 *Your device is not eligible to be replaced. If it is broken, 
        //                 submit a request to <a href="${targetUrl}" target="_blank" style="color: red; text-decoration: underline;">this link</a>
        //             </div>
        //         `;

        // Display the alert right before the hidden section
        //$(".ChangeWirelessCarrierSection").before(alertHtml);
     // } else {
        //console.log("today > eligibilityDate");
        // If today is equal to or greater than the eligibility date, reset the form state
        $(".ChangeWirelessCarrierSection").show();
        $("#change_carrier_redirect_button").show();
      //}
    } else {
      // Fallback: If no date value exists, ensure the section remains visible
      $(".ChangeWirelessCarrierSection").show();
    }

    var subscriptionNumber = $(this).val();
    $(".dcontainer").hide();
    $(".devicemodel").val("");
    var mobilenumber = $(this).find("option:selected").data("mnumber");
    var index = $(this).find("option:selected").index();
    var carrierName = $(this).val();
    var devicemodel = $(this).find("option:selected").data("device");
    console.log(devicemodel);
    $(".dcontainer").show();
    $(".devicemodel").val(devicemodel);
    $(".carrier").val(carrierName);
    $(".upgrade-eligibility-date").val(
      $(this).find("option:selected").data("upgrade-eligibility-date"),
    );
    // var userRole = $(this).data('urole');
    let redirectUrlsObj = $("#redirectUrlsObj").val();
    $.ajax({
      url: ajaxurl,
      type: "POST",
      data: {
        action: "store_mobile_number",
        orderfor_mobile: mobilenumber,
      },
      success: function (response) {},
    });

    var nextAnchorBtn = $(this)
      .closest(".change-phn-carrier")
      .find('a[id="change_carrier_redirect_button"]');

    let redirectUrls = JSON.parse(redirectUrlsObj);
    let redirectUrl = '';
    let thumbnail = '';
   
    if(carrierName == "Verizon US")
    {
        thumbnail = "/wp-content/uploads/2025/04/att-logo-transparent.png";
        
        redirectUrl = "/product-category/change_carrier/att_change_carrier/";
    }else{
thumbnail = "/wp-content/uploads/2025/04/Verizon-new.png";
redirectUrl = "/product-category/change_carrier/verizon_change_carrier/";
    }
    console.log(redirectUrl+'--redirectUrl');
    nextAnchorBtn.attr("href", redirectUrl);
    $('#change_carrier_redirect_button').attr('href', redirectUrl);
    $('.changecarrierimg').attr('src',thumbnail);
    $(".ChangewirelessCarrierSection").show();
    $("#change_carrier_redirect_button").show();
  },
);

$("#change_continue_button").on("click", function (e) {
  e.preventDefault();
  const categoryId = $(this).attr("data-term");
  const email = $("#change_emp_email").val();

  $(".change-carrier-content").show();
  if (email == "") {
    $(".change-carrier-content").html(
      '<div style="text-align:center"><h6>Please Enter Email Address</h6></div>',
    );
  } else {
    $(".change-carrier-content").html('<div class="loading">Loading...</div>');
    $.ajax({
      url: ajaxurl,
      type: "POST",
      data: {
        action: "form_get_data",
        email,
        orderfor: "other",
      },
      success: function (response) {
        console.log(response.data);
        let html = "";

        if (response.success) {
          var data = response.data;

          if (
            $.isEmptyObject(data) ||
            Object.values(data).every((value) => value === "")
          ) {
            console.log("Response data is blank.");
            $(".showUpgradeRequest").show();
          } else {
            $(".showUpgradeRequest").hide();
          }

                  let subscriptionNumberArray = data.SubscriptionNumber
      
        
        if(subscriptionNumberArray == undefined || subscriptionNumberArray == '' || subscriptionNumberArray == null || subscriptionNumberArray == ' '){

          $(".change-carrier-content").html(`<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%; margin: 50px  auto !important;' class='apiUser-not-found'> No phone number found for the entered ID.</h2>`);
            
            return;
        }

          let subscriptionNumbers = data.SubscriptionNumber.split(",");
          let carriers = data.WirelessCarrier.split(",");
          let devicemodel = data.DeviceModel.split(",");
          let contractExpirationDate = data.ContractExpirationDate.split(",");
          //var urole = data.userRole;
          // dummy data
          //let subscriptionNumbers = ['1234567890', '0987654321'];
          //let carriers = ['Rogers Wireless', 'AT&T'];

          console.log(subscriptionNumbers, "subscriptionNumbers");
          console.log(carriers, "carriers");
          console.log(contractExpirationDate, "contractExpirationDate");
          // Create a Set from the array to automatically remove duplicates
          //const uniqueSubscriptions = [...new Set(subscriptionNumbers)];
          //const uniqueCarriers = [...new Set(carriers)];
          //const uniqueCarriers = carriers;
          // Populate the dropdown with unique subscription numbers

          // check if subscriptionNumbers is empty
          if (subscriptionNumbers.length > 0) {
            let numberOptions = "";
            let carrierOptions = "";

            // create dropdown options , its label with subscription number and option value with carr
            subscriptionNumbers.forEach(function (number, index) {
              let trimmed = number.trim();
              let masked = "";
              if (!trimmed || trimmed.length < 4) {
                masked =  trimmed;
              } else {
                masked =  (
                  trimmed.slice(0, -4).replace(/\d/g, "*") + trimmed.slice(-4)
                );
              }

              numberOptions += `<option value="${carriers[index].trim()}" data-mnumber="${trimmed}" data-device="${devicemodel[index].trim()}" data-upgrade-eligibility-date="${contractExpirationDate[index].trim()}">${trimmed}</option>`;
            });

            html += `<h6>Please select the subscription number that you wish to upgrade</h6>
                            <div class="upgrade-device-phn-carrier">
                                <div class="upgrade-device-phn-carrier-inner">
                                    <label for="ChangeMopbileNo">Mobile Number</label>
                                    <select name="ChangeMopbileNo" id="ChangeMopbileNo" data-urole = "">
                                        <option value="">Select a Subscription</option>
                                        ${numberOptions}
                                    </select>
                                    <div class="dcontainer" style="display:none">
                                    <div> <label for="current_device_model">Device Model</label>
                                     <input type="text" value="" readonly class="devicemodel" /></div>
                                   <div>  <label for="current_carrier">Carrier</label>
                                    <input type="text" value="" readonly class="carrier" /></div>
                                   <div> <label for="current_upgrade_eligibility_date">Upgrade Eligibility Date</label>
                                    <input type="text" value="" readonly class="upgrade-eligibility-date" /></div>
                                    </div>
                                </div>
                                <div class="change-phn-carrier-inner ChangeWirelessCarrierSection" style="display: none; text-align:center">
                                <h3>Please select carrier</h3>
                                    <a class="" href="#" id="change_carrier_redirect_button" style="display:inline-block"><img class="changecarrierimg" src=""></a>
                                </div>
                            </div>`;

            $(".change-carrier-content").html(html);
          } else {
            $(".change-carrier-content").html(
              "<p>No subscriptions found for this user.</p>",
            );
          }
          //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

          // Ppulate carrier  with first valid value
        }
      },
      error: function (err) {
        console.log(err);
      },
    });
  }
});

/*  $('.transfer-service-in').on('click', function (e) {
        e.preventDefault();


        const categoryId = $(this).attr("data-term");

        //alert(categoryId);

        $(".transfer-service-in-popup").show().addClass('modal-open');
        $('.pop-up-content-wrap').html('<div class="loading">Loading...</div>');


        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'get_category_logo',
                categoryId: categoryId
            },
            success: function (response) {

                //console.log(response);


                if (response) {


                    $('.pop-up-content-wrap').html(response);
                    // $(".transfer-service-in-popup").show().addClass('modal-open');
                } else {

                    alert("No content found for this category.");
                }
            },
            error: function (xhr, status, error) {

                console.error("AJAX error:", status, error);
                alert("There was an error loading the content.");
            }
        });
    });

*/

//toggle the component with class accordion_body
$(".accordion_head").click(function () {
  if ($(".accordion_body").is(":visible")) {
    $(".accordion_body").slideUp(300);
    $(".plusminus").text("+");
  }
  if ($(this).next(".accordion_body").is(":visible")) {
    $(this).next(".accordion_body").slideUp(300);
    $(this).parent().removeClass("acc_loaded");
    $(this).children(".plusminus").text("+");
  } else {
    //$(this).parent().find('.fluid-loader-container').show();
    $(this).next(".accordion_body").slideDown(300);
    $(this).children(".plusminus").text("-");
  }
});

/*
 *
 */
setTimeout(() => {
  updateEligible();
}, 100);
function updateEligible() {
  var eligibleToUpgrade = $("#eligibleToUpgrade").val();
  eligibleToUpgrade = $.trim(eligibleToUpgrade);

  if (eligibleToUpgrade != null && eligibleToUpgrade != "") {
    $(".elegible_to_upgrade_lost_device select")
      .val(eligibleToUpgrade)[0]
      .dispatchEvent(new Event("change", { bubbles: true }));
  }
}
/*
 *Added to cart Message
 */
$(document.body).on("added_to_cart", function () {
  window.location.href = "/cart";
  toastr.success("Product has been added to cart");
});

// Toastr options (optional, customize as needed)
toastr.options = {
  closeButton: true,
  debug: false,
  newestOnTop: true,
  progressBar: true,
  positionClass: "toast-bottom-right",
  preventDuplicates: false,
  onclick: null,
  showDuration: "300",
  hideDuration: "1000",
  timeOut: "5000",
  extendedTimeOut: "1000",
  showEasing: "swing",
  hideEasing: "linear",
  showMethod: "fadeIn",
  hideMethod: "fadeOut",
};
/*
 *Added to cart Message End
 */
setTimeout(() => {
  if ($(".wc-block-checkout__no-payment-methods-notice").length > 0) {
    $(".wc-block-checkout__no-payment-methods-notice")
      .closest("fieldset")
      .hide();
  }
}, 1000);

$(".new-device-popup").hide();
$(".port-personal-popup").hide();
$(".change-carrier-popup").hide();
$(".upgrade-device-popup").hide();
$(".transfer-service-in-popup").hide();

$(".new-device").click(function () {
  $(".new-device-popup").show();
  $(".new-device-popup").addClass("modal-open");
});
$(".port-personal").click(function () {
  $(".port-personal-popup").show();
  $(".port-personal-popup").addClass("modal-open");
});
$(".change-carrier").click(function () {
  $(".change-carrier-popup").show();
  $(".change-carrier-popup").addClass("modal-open");
});
$(".upgrade-device").click(function () {
  $(".upgrade-device-popup").show();
  $(".upgrade-device-popup").addClass("modal-open");
});
$(".transfer-service-in").click(function () {
  $(".transfer-service-in-popup").show();
  $(".transfer-service-in-popup").addClass("modal-open");
});
$(".close-btn, .bg-overlay").click(function () {
  $(".new-device-popup").hide();
  $(".new-device-popup").removeClass("modal-open");

  $(".upgrade-device-popup").hide();
  $(".upgrade-device-popup").removeClass("modal-open");

  $(".port-personal-popup").hide();
  $(".port-personal-popup").removeClass("modal-open");

  $(".change-carrier-popup").hide();
  $(".change-carrier-popup").removeClass("modal-open");

  $(".transfer-service-in-popup").hide();
  $(".transfer-service-in-popup").removeClass("modal-open");
});

var loader = jQuery(".edgtf-smooth-transition-loader");
jQuery("div.reporting  a").attr("href", "javascript:void(0)");
jQuery("div.reporting  a").attr("target", "");

jQuery("div.reporting a").click(function () {
  //loader.show();
  jQuery.ajax({
    type: "post",
    url: ajaxurl,
    data: {
      action: "create_secure_channel",
    },
    success: function (response) {
      var result = jQuery.parseJSON(response);
      if (result.BackendApiKey.length > 0 && result.FrontendApiKey.length > 0) {
        // console.log(result.BackendApiKey);
        // console.log(result.FrontendApiKey);
        // console.log(result.old_hash_key);
        // console.log(result.session_id);
        // console.log(result.oldhashcreated);
        var ezwimWindow = window.open("", "_blank");
        jQuery.ajax({
          type: "post",
          url: ajaxurl,
          data: {
            action: "get_reporting_pass_through_url",
          },
          //async: false,
          success: function (response) {
            var result = jQuery.parseJSON(response);
            console.log(result);
            if (result[0] && result[0] != "") {
              //let newTab = window.open();
              //newTab.location.href = result[0];
              //window . open(result[0], '_blank');
              //window.location.href = result[0];
              ezwimWindow.location.href = result[0];
              // var win = window.open(result[0], '_blank');
            }
            loader.hide();
          },
          error: function (err) {
            console.log(err);
            loader.hide();
          },
        });
      }
      //loader.hide();
    },
    error: function (err) {
      console.log(err);
      loader.hide();
    },
  });
});

$(".employee-details-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_p0ub8").val();

  //console.log(email);

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $("#field_qh4icy24112").val(data.FirstName);
        $("#field_ocfup1122").val(data.LastName);

        $("#field_nw3ks").val(data.ManagerFirstName);
        $("#field_kb9fq").val(data.ManagerLastName);
        $("#field_21zih").val(data.ManagerEmailId);

        // Populate cost center dropdown
        let costCentreDropdown = $("#field_nctb1");
        costCentreDropdown.empty(); // Clear existing options
        // field_gkjkm cost centre field
        $("#field_gkjkm").val(data.LOSCostCentre);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $("#field_wiuew").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $("#field_q4gxy").val(firstValidDeviceModel);

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $("#field_stj24").val(firstValidSubscriptionStatus);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_42x5p").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_42x5p").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $("#field_wiuew").val(WirelessCarrier[index]);
  $("#field_q4gxy").val(DeviceModel[index]);
  $("#field_stj24").val(CarrierStatus[index]);
  // field_gkjkm cost centre field
  $("#field_gkjkm").val(losCostCentre[index]);
});

$(".enroll-personal-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_tqbxh443").val();

  //console.log(email);

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $("#field_qh4icy2411543").val(data.FirstName);
        $("#field_ocfup11443").val(data.LastName);

        // Populate cost center dropdown
        let costCentreDropdown = $("#field_nctb1443");
        costCentreDropdown.empty(); // Clear existing options
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".change-cost-centre-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_tqbxh442").val();

  //console.log(email);

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        // Fill form fields

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        $("#field_qh4icy2411542").val(data.FirstName);
        $("#field_ocfup11442").val(data.LastName);

        //$("#field_823e8a").val(data.CostCentre);

        // Populate cost center dropdown
        let costCentreDropdown = $("#field_2jorm");
        costCentreDropdown.empty(); // Clear existing options

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m342");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $("#field_wiuew342").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $("#field_xr2fm").val(firstValidDeviceModel);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $("#field_823e8a").val(firstValidLosCostCentre);

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $("#field_schhk").val(firstValidSubscriptionStatus);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_hysmw").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m342", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_hysmw").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");

  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $("#field_wiuew342").val(WirelessCarrier[index]);
  $("#field_xr2fm").val(DeviceModel[index]);
  $("#field_schhk").val(CarrierStatus[index]);
  $("#field_823e8a").val(losCostCentre[index]);
});

$(document).on("keyup", "#field_ygbd7", function () {
  let email = $(this).val();
  console.log(email);

  $.ajax({
    url: ajaxurl,
    type: "POST",

    dataType: "json",
    data: {
      action: "form_get_data",
      email: email,
    },
    success: function (response) {
      var data = response.data;

      if (
        $.isEmptyObject(data) ||
        Object.values(data).every((value) => value === "")
      ) {
        console.log("Response data is blank.");
        $(".showUpgradeRequest2").show();
      } else {
        $(".showUpgradeRequest2").hide();
      }
    },
    error: function () {
      console.error("Error fetching data");
    },
  });
});
$(".cancel-wireless-contract-form").click(function (e) {
  e.preventDefault();
  // Collect data
  //const mobile = $('#field_uqo6m35').val();
  const email = $(".user_email input").val();
  //console.log(email);

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }

        // Fill form fields
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);
        //$(".los_cost_centre input").val(data.CostCentre);

        $(".manager_fname input").val(data.ManagerFirstName);
        $(".manager_lname input").val(data.ManagerLastName);
        $(".manager_email input").val(data.ManagerEmailId);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        let contractExpirationDates = getFirstNonEmptyValue(
          data.ContractExpirationDate,
        );
        let firstContractExpirationDate = contractExpirationDates || "Yes";
        $(".upgrade_eligible_date input").val(firstContractExpirationDate);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m35");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $(".subscription_status input").val(firstValidSubscriptionStatus);

        // Populate cost center dropdown
        let costCentreDropdown = $("#field_mib3l");
        costCentreDropdown.empty(); // Clear existing options

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_5tfnt").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "ContractExpirationDate",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m35", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_5tfnt").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");

  var ContractExpirationDate = parseOtherData.ContractExpirationDate.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $(".carrier_name input").val(WirelessCarrier[index]);
  $(".device_model input").val(DeviceModel[index]);
  $(".subscription_status input").val(CarrierStatus[index]);

  $(".los_cost_centre input").val(losCostCentre[index]);

  if (ContractExpirationDate[index] != " ") {
    var contractDateWithoutTime = convertToDateOnlyOriginalFormat(
      ContractExpirationDate[index],
    );

    if (contractDateWithoutTime != "Invalid Date") {
      $(".upgrade_eligible_date input").val(contractDateWithoutTime);
    } else {
      $(".upgrade_eligible_date input").val("Yes");
    }
  } else {
    $(".upgrade_eligible_date input").val("Yes");
  }
});

$(document).on(
  "keyup",
  ".current_cost_center .chosen-search-input",
  function () {
    let text = $(this).val();
    console.log(text);
    let select = $(".current_cost_center select");

    //select.append('<option value="">Search Cost Centre...</option>');
    $.ajax({
      url: ajaxurl,
      type: "POST",

      dataType: "json",
      data: {
        action: "get_cost_centres",
        text: text,
      },
      success: function (response) {
        let select_html = "";
        if (response.length > 0) {
          for (let i = 0; i < response.length; i++) {
            let costcentre_ = response[i].CostCentre;
            select_html +=
              '<option value="' +
              response[i].CostCentre +
              '">' +
              response[i].CostCentre +
              "</option>";
          }
        } else {
          select_html += '<option value="">No Cost Centre Found..</option>';
        }

        select.html(select_html);
        $(".chosen-search-input").focus();
      },
      error: function () {
        console.error("Error fetching data");
      },
      complete: function () {
        let searchInputValue = $(
          ".current_cost_center .chosen-search-input",
        ).val();
        select.trigger("chosen:updated");
        $(".current_cost_center .chosen-search-input").val(searchInputValue);
      },
    });
  },
);
$(".current_cost_center select").chosen({
  allow_single_deselect: true,
  no_results_text: "Searching...",
  placeholder_text_single: "Select Cost Centre...",
});

$(document).on(
  "keyup",
  ".search_cost_center .chosen-search-input",
  function () {
    let text = $(this).val();
    console.log(text);
    let select = $(".search_cost_center select");

    //select.append('<option value="">Search Cost Centre...</option>');
    $.ajax({
      url: ajaxurl,
      type: "POST",

      dataType: "json",
      data: {
        action: "get_cost_centres",
        text: text,
      },
      success: function (response) {
        let select_html = "";
        if (response.length > 0) {
          for (let i = 0; i < response.length; i++) {
            let costcentre_ = response[i].CostCentre;
            select_html +=
              '<option value="' +
              response[i].CostCentre +
              '">' +
              response[i].CostCentre +
              "</option>";
          }
        } else {
          select_html += '<option value="">No Cost Centre Found..</option>';
        }

        select.html(select_html);
        //select.trigger("chosen:updated");
        $(".chosen-search-input").focus();
      },
      error: function () {
        console.error("Error fetching data");
      },
      complete: function () {
        // Hide the loader after the AJAX request completes
        //$('#loader').hide();
        // Preserve the current search input value
        let searchInputValue = $(
          ".search_cost_center .chosen-search-input",
        ).val();

        // Manually trigger the Chosen refresh without resetting the search input text
        select.trigger("chosen:updated");

        // Reapply the preserved search input text
        $(".search_cost_center .chosen-search-input").val(searchInputValue);
      },
    });
  },
);
$(".search_cost_center select").chosen({
  allow_single_deselect: true,
  no_results_text: "Searching...",
  placeholder_text_single: "Select Cost Centre...",
});

$(".return-device-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_tqbxh44333").val();

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $("#field_qh4icy241154333").val(data.FirstName);
        $("#field_ocfup1144333").val(data.LastName);
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".transfer-coorp-to-personal-device-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_tqbxh4433").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
      check: "all",
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $("#field_qh4icy24115433").val(data.FirstName);
        $("#field_ocfup114433").val(data.LastName);
        //  $("#field_vlzno").val(data.CostCentre);
        $("#field_ce0gv").val(data.WorkCountry);
        $("#field_1oveg").val(
          data.ManagerFirstName + " " + data.ManagerLastName,
        );
        $("#field_v9rb8").val(data.ManagerEmailId);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $("#field_wiuew3433").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $("#field_dj3ub").val(firstValidDeviceModel);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $("#field_vlzno").val(firstValidLosCostCentre);
        // $(".los_cost_centre input").val(firstValidLosCostCentre);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m3433");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        /*  subscriptionNumbers.forEach(function (number) {
                        subscriptionDropdown.append(`<option value="${number.trim()}">${number.trim()}</option>`);
                    }); */

        subscriptionNumbers.forEach(function (number) {
          let trimmed = number.trim();
          let masked = maskMobileNumber(trimmed);
          subscriptionDropdown.append(
            `<option value="${trimmed}" data-full="${trimmed}">${masked}</option>`,
          );
        });

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_i3piv").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m3433", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_i3piv").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $("#field_wiuew3433").val(WirelessCarrier[index]);
  $("#field_dj3ub").val(DeviceModel[index]);
  $("#field_2ov21").val(CarrierStatus[index]);
  // $(".los_cost_centre input").val(losCostCentre[index]);
  $("#field_vlzno").val(losCostCentre[index]);
});
$(".transfer-personal-to-coorp-device-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_tqbxh44334").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }

        var mngname = data.ManagerFirstName + " " + data.ManagerLastName;
        // Fill form fields
        $("#field_qh4icy241154334").val(data.FirstName);
        $("#field_ocfup1144334").val(data.LastName);
        $("#field_k822n").val(data.CostCentre);
        $("#field_vq3gv").val(data.WorkCountry);
        $("#field_w8yt4").val(mngname);
        $("#field_chood").val(data.ManagerEmailId);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_i3piv2").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m34333", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_i3piv2").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $("#field_wiuew34333").val(WirelessCarrier[index]);
});

$(".temporary-suspension-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        // Fill form fields

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);

        $(".manager_fname input").val(data.ManagerFirstName);
        $(".manager_lname input").val(data.ManagerLastName);
        $(".manager_email input").val(data.ManagerEmailId);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m32");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $(".subscription_status input").val(firstValidSubscriptionStatus);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_62fgi").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m32", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_62fgi").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");

  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $(".carrier_name input").val(WirelessCarrier[index]);
  $(".device_model input").val(DeviceModel[index]);
  $(".subscription_status input").val(CarrierStatus[index]);
  $(".los_cost_centre input").val(losCostCentre[index]);
});

$(".unsuspend-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
      check: "all",
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);

        //$(".los_cost_centre input").val(data.CostCentre);
        $(".country input").val(data.WorkCountry);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        $(".manager_fname input").val(
          data.ManagerFirstName + " " + data.ManagerLastName,
        );
        //  $(".manager_lname input").val(data.ManagerLastName);
        $(".manager_email input").val(data.ManagerEmailId);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_shsc2");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        // subscriptionNumbers.forEach(function (number) {
        //     subscriptionDropdown.append(`<option value="${number.trim()}">${number.trim()}</option>`);
        // });

        //with masking
        subscriptionNumbers.forEach(function (number) {
          let trimmed = number.trim();
          let masked = maskMobileNumber(trimmed);
          subscriptionDropdown.append(
            `<option value="${trimmed}" data-full="${trimmed}">${masked}</option>`,
          );
        });

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $(".subscription_status input").val(firstValidSubscriptionStatus);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_5x800").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_shsc2", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_5x800").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $(".carrier_name input").val(WirelessCarrier[index]);
  $(".device_model input").val(DeviceModel[index]);
  $(".subscription_status input").val(CarrierStatus[index]);
});

$(".service_request-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $("#field_esfj").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $("#field_3lzo").val(data.FirstName);
        $("#field_mophz").val(data.LastName);
        $("#field_2ym5p").val(data.WorkCountry);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_zm2dh").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".change-my-mobile-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);

        $(".manager_fname input").val(data.ManagerFirstName);
        $(".manager_lname input").val(data.ManagerLastName);
        $(".manager_email input").val(data.ManagerEmailId);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m3432");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $(".subscription_status input").val(firstValidSubscriptionStatus);

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_isusu").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m3432", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_isusu").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $(".carrier_name input").val(WirelessCarrier[index]);
  $(".device_model input").val(DeviceModel[index]);
  $(".subscription_status input").val(CarrierStatus[index]);
  $("#field_udml5").val(losCostCentre[index]);
});

$(".replace-sim-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;
        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);
        //$(".los_cost_centre input").val(data.CostCentre);

        $(".manager_fname input").val(data.ManagerFirstName);
        $(".manager_lname input").val(data.ManagerLastName);
        $(".manager_email input").val(data.ManagerEmailId);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_h803a2");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        $("#field_v2s1m2").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".activate-existing-device-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }
        // Fill form fields
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);

        $(".manager_fname input").val(data.ManagerFirstName);
        $(".manager_lname input").val(data.ManagerLastName);
        $(".manager_email input").val(data.ManagerEmailId);
        //$(".los_cost_centre input").val(data.CostCentre);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_h803a");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        $("#field_v2s1m2").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".activate-existing-device-form-second").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email_second input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest2").show();
        } else {
          $(".showUpgradeRequest2").hide();
        }
        // Fill form fields
        $("#field_2073l").val(data.FirstName);
        $("#field_a9dll").val(data.LastName);

        $(".manager_fname_second input").val(data.ManagerFirstName);
        $(".manager_lname_second input").val(data.ManagerLastName);
        $(".manager_email_second input").val(data.ManagerEmailId);
        //$(".los_cost_centre input").val(data.CostCentre);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $("#field_rhb1e").val(firstValidLosCostCentre);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $("#field_f5e6x").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_mzi8n");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        $("#field_v2s1m2").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".reassign-first-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
      check: "all",
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }

        // Fill form fields
        $(".first_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);
        // $(".los_cost_centre input").val(data.CostCentre);
        $(".country input").val(data.WorkCountry);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        let firstValidDeviceModel = deviceModels || "No Device Model Available";
        $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_uqo6m34");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        console.log(subscriptionNumbers);
        // poulate device model with first valid value
        let manager_fnames = getFirstNonEmptyValue(data.ManagerFirstName);
        let firstValidManagerFname =
          manager_fnames || "No Manager First Name Available";
        $(".manager_fname input").val(firstValidManagerFname);

        // poulate device model with first valid value
        let manager_lnames = getFirstNonEmptyValue(data.ManagerLastName);
        let firstValidManagerLname =
          manager_lnames || "No Manager Last Name Available";
        $(".manager_lname input").val(firstValidManagerLname);

        // poulate device model with first valid value
        let manager_emails = getFirstNonEmptyValue(data.ManagerEmailId);
        let firstValidManagerEmail =
          manager_emails || "No Manager Email Available";
        $(".manager_email input").val(firstValidManagerEmail);

        // subscriptionNumbers.forEach(function (number) {
        //     subscriptionDropdown.append(`<option value="${number.trim()}">${number.trim()}</option>`);
        // });

        //with masking
        subscriptionNumbers.forEach(function (number) {
          let trimmed = number.trim();
          let masked = maskMobileNumber(trimmed);
          subscriptionDropdown.append(
            `<option value="${trimmed}" data-full="${trimmed}">${masked}</option>`,
          );
        });

        // Populate Subscription status with first valid value
        let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        let firstValidSubscriptionStatus = subscriptionStatus || "";
        $(".subscription_status input").val(firstValidSubscriptionStatus);

        // Populate cost center dropdown
        let costCentreDropdown = $("#field_mib3l");
        costCentreDropdown.empty(); // Clear existing options

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_wurdm").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", "#field_uqo6m34", function () {
  var subscriptionNumber = $(this).val();
  var index = $(this).find("option:selected").index();
  var otherData = $("#field_wurdm").val();
  var parseOtherData = JSON.parse(otherData);
  var CarrierStatus = parseOtherData.CarrierStatus.split(",");
  var WirelessCarrier = parseOtherData.WirelessCarrier.split(",");
  var DeviceModel = parseOtherData.DeviceModel.split(",");
  var losCostCentre = parseOtherData.LOSCostCentre.split(",");
  console.log(DeviceModel);
  //console.log(index);

  // now update relative fields
  $(".carrier_name input").val(WirelessCarrier[index]);
  $(".device_model input").val(DeviceModel[index]);
  $(".subscription_status input").val(CarrierStatus[index]);
  $(".los_cost_centre input").val(losCostCentre[index]);
});

$(".reassign-second-form").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".assign_user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest2").show();
        } else {
          $(".showUpgradeRequest2").hide();
        }
        // Fill form fields
        $(".assign_first_name input").val(data.FirstName);
        $(".assign_last_name input").val(data.LastName);

        $(".assign_manager_fname input").val(
          data.ManagerFirstName + " " + data.ManagerLastName,
        );
        //  $(".assign_manager_lname input").val(data.ManagerLastName);
        $(".assign_manager_email input").val(data.ManagerEmailId);
        $(".assign_manager_cost_centre input").val(data.CostCentre);
        $("#field_2lh1v").val(data.WorkCountry);

        // Populate cost center dropdown
        let costCentreDropdown = $("#field_mib3l");
        costCentreDropdown.empty(); // Clear existing options
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(document).on("change", ".activate_car", function () {
  const carrier = $("#field_fvpr1").val();
  var device_type = $("#field_i7p4x").val();

  console.log(carrier);
  console.log(device_type);

  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data_with_carrier",
      carrier,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        //var data = response.data;

        var deviceType = device_type;

        var tcoPrice = [];
        $.each(response.data, function (index, item) {
          if (item.DeviceType === deviceType) {
            tcoPrice.push(item.TcoPrice);
          }
        });
        //console.log('TcoPrice for ' + deviceType + ':', tcoPrice[0]);
        $("#field_g54q3").val(parseFloat(tcoPrice[0]).toFixed(2));
        //console.log('TcoPrice for ' + deviceType + ':', tcoPrice);
      }
    },
    error: function (err) {
      console.log(err);
    },
  });

  // // now update relative fields
  // $(".carrier_name input").val(WirelessCarrier[index]);
  // $(".device_model input").val(DeviceModel[index]);
  // $(".subscription_status input").val(CarrierStatus[index]);
});

$(document).on("change", ".change_status", function () {
  var selectedValue = $(this).val();
  var ticketId = $(this).data("id");
  var selectElement = $(this); // Store the select element for later use

  Swal.fire({
    title: "Are you sure?",
    text: "You are about to change the status to: " + selectedValue,
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirm",
    cancelButtonText: "Cancel",
     html: `<label for="swal-note" style="display:block; text-align:left; margin-bottom:5px;">You are about to change the status to:  ${selectedValue}</label>
                <label for="swal-note" style="display:block; text-align:left; margin-bottom:5px;">Note:</label>
                <textarea id="swal-note" class="swal2-textarea" placeholder="Enter your note here..."></textarea>
            `,
    preConfirm: () => {
                const note = document.getElementById('swal-note').value.trim();
                if (!note) {
                Swal.showValidationMessage('Please enter your note');
                }
                return note; // return value will be passed to result.value
            }
  }).then((result) => {
     console.log(result);
    if (result.isConfirmed) {
      // User confirmed, proceed with AJAX request
     
                const note = result.value;
                console.log(note);
      $.ajax({
        url: ajaxurl, // WordPress AJAX handler
        type: "POST",
        data: {
          action: "ticket_approve_and_reject", // Your WordPress action hook
          ticket_id: ticketId,
          status: selectedValue,
          note
        },
        success: function (response) {
          console.log("Update successful:", response);
          selectedValue =
            selectedValue.charAt(0).toUpperCase() + selectedValue.slice(1);
          selectElement.hide().after(selectedValue); // Hide the select element
          Swal.fire("Success!", "Status has been updated.", "success");
        },
        error: function (errorThrown) {
          console.log("Update failed:", errorThrown);
          Swal.fire(
            "Error!",
            "Something went wrong. Changes not saved.",
            "error",
          );
          // Optionally revert the select box to its previous value on error
          var previousValue = $selectElement.data("previous-value");
          if (previousValue) {
            $selectElement.val(previousValue);
          }
        },
      });
    } else if (result.dismiss === Swal.DismissReason.cancel) {
      // User cancelled, show "changes not done" message
      Swal.fire("Cancelled", "Changes were not applied.", "info");
      // Optionally revert the select box to its previous value
      var previousValue = $selectElement.data("previous-value");
      if (previousValue) {
        $selectElement.val(previousValue);
      }
    }
  });

  // Store the current value as the previous value for potential rollback
  $(this).data("previous-value", $(this).val());
});


$(document).on("click", ".ticket_status_change", function () {
  var selectedValue = $(this).attr('data-tid');
  var ticketId = $("#change_status_ticketID").val();
  var selectElement = $(this);
  var statusBox = $(this).parent();
   // Store the select element for later use

  console.log(selectedValue, ticketId, selectElement);

  //return false; // Prevent default action for testing purpose
$(".tdp-staus-loader").show();
  Swal.fire({
    title: "Are you sure?",
    text: "You are about to change the status to: " + selectedValue,
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirm",
    cancelButtonText: "Cancel",
     html: `<label for="swal-note" style="display:block; text-align:left; margin-bottom:5px;">You are about to change the status to:  ${selectedValue}</label>
                <label for="swal-note" style="display:block; text-align:left; margin-bottom:5px;">Note:</label>
                <textarea id="swal-note" class="swal2-textarea" placeholder="Enter your note here..."></textarea>
            `,
    preConfirm: () => {
                const note = document.getElementById('swal-note').value.trim();
                if (!note) {
                Swal.showValidationMessage('Please enter your note');
                }
                return note; // return value will be passed to result.value
            }
  }).then((result) => {
     console.log(result);
    if (result.isConfirmed) {
      // User confirmed, proceed with AJAX request
     
                const note = result.value;
                console.log(note);
      $.ajax({
        url: ajaxurl, // WordPress AJAX handler
        type: "POST",
        data: {
          action: "ticket_approve_and_reject", // Your WordPress action hook
          ticket_id: ticketId,
          status: selectedValue,
          note
        },
        success: function (response) {
          console.log("Update successful:", response);
          // selectedValue =
          //   selectedValue.charAt(0).toUpperCase() + selectedValue.slice(1);
          //selectElement.hide().after(selectedValue); // Hide the select element
          Swal.fire("Success!", "Status has been updated.", "success");
          $(".tdp-staus-loader").hide();
          if(selectedValue === "approved") {
            statusBox.html(`<div class="ticket_status_wrap" data-id="${ticketId}">
                                    <a javascript:void(0); style="text-align:center;" class="button ticket_status_changed approve">Approved</a></div>`);
          } else if(selectedValue === "rejected") {
            statusBox.html(`<div class="ticket_status_wrap" data-id="${ticketId}">
                                    <a javascript:void(0); style="text-align:center;" class="button">Rejected</a></div>`);
          }
          //location.reload(); // Reload the page to reflect changes
          
        },
        error: function (errorThrown) {
          $(".tdp-staus-loader").hide();
          console.log("Update failed:", errorThrown);
          Swal.fire(
            "Error!",
            "Something went wrong. Changes not saved.",
            "error",
          );

          // Optionally revert the select box to its previous value on error
          // var previousValue = $selectElement.data("previous-value");
          // if (previousValue) {
          //   //$selectElement.val(previousValue);
          // }
        },
      });
    } else if (result.dismiss === Swal.DismissReason.cancel) {
      
      
      $(".tdp-staus-loader").hide();

      // User cancelled, show "changes not done" message
      Swal.fire("Cancelled", "Changes were not applied.", "info");
      // Optionally revert the select box to its previous value
      // var previousValue = $selectElement.data("previous-value");
      // if (previousValue) {
      //   $selectElement.val(previousValue);
      // }
    }
  });

  // Store the current value as the previous value for potential rollback
  //$(this).data("previous-value", $(this).val());
});

$(".change-switch-device-form-second").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email_second input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }

        // Fill form fields
        $(".secondary_user_first_name input").val(data.FirstName);
        $(".secondary_user_last_name input").val(data.LastName);
        //$(".los_cost_centre input").val(data.CostCentre);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".secondary_user_los_cost_centre input").val(firstValidLosCostCentre);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".secondary_user_carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        // let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        // let firstValidDeviceModel = deviceModels || "No Device Model Available";
        // $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_mzi8n");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        console.log(subscriptionNumbers);
        // poulate device model with first valid value
        let manager_fnames = getFirstNonEmptyValue(data.ManagerFirstName);
        let firstValidManagerFname =
          manager_fnames || "No Manager First Name Available";
        $(".secondary_user_manager_fname input").val(firstValidManagerFname);

        // poulate device model with first valid value
        let manager_lnames = getFirstNonEmptyValue(data.ManagerLastName);
        let firstValidManagerLname =
          manager_lnames || "No Manager Last Name Available";
        $(".secondary_user_manager_lname input").val(firstValidManagerLname);

        // poulate device model with first valid value
        let manager_emails = getFirstNonEmptyValue(data.ManagerEmailId);
        let firstValidManagerEmail =
          manager_emails || "No Manager Email Available";
        $(".secondary_user_manager_email input").val(firstValidManagerEmail);

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // // Populate Subscription status with first valid value
        // let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        // let firstValidSubscriptionStatus = subscriptionStatus || "";
        // $(".subscription_status input").val(firstValidSubscriptionStatus);

        // // Populate cost center dropdown
        // let costCentreDropdown = $("#field_mib3l");
        // costCentreDropdown.empty(); // Clear existing options

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_wurdm").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});

$(".change-switch-device-form-first").click(function (e) {
  e.preventDefault();
  // Collect data
  const email = $(".user_email input").val();
  $.ajax({
    url: ajaxurl,
    type: "POST",
    data: {
      action: "form_get_data",
      email,
    },
    success: function (response) {
      //console.log(response.data);

      if (response.success) {
        var data = response.data;

        if (
          $.isEmptyObject(data) ||
          Object.values(data).every((value) => value === "")
        ) {
          console.log("Response data is blank.");
          $(".showUpgradeRequest").show();
        } else {
          $(".showUpgradeRequest").hide();
        }

        // Fill form fields
        $(".p_ur_emp_fir_name input").val(data.FirstName);
        $(".last_name input").val(data.LastName);
        //$(".los_cost_centre input").val(data.CostCentre);

        let losCostCentres = getFirstNonEmptyValue(data.LOSCostCentre);
        let firstValidLosCostCentre =
          losCostCentres || "No Cost Centre Available";
        $(".los_cost_centre input").val(firstValidLosCostCentre);

        // Ppulate carrier  with first valid value
        let carriers = getFirstNonEmptyValue(data.WirelessCarrier);
        let firstValidCarrier = carriers || "No Carrier Available";
        $(".carrier_name input").val(firstValidCarrier);

        // poulate device model with first valid value
        // let deviceModels = getFirstNonEmptyValue(data.DeviceModel);
        // let firstValidDeviceModel = deviceModels || "No Device Model Available";
        // $(".device_model input").val(firstValidDeviceModel);

        // Populate the Wireless Mobile Number dropdown
        let subscriptionDropdown = $("#field_h803a");
        subscriptionDropdown.empty(); // Clear existing options

        let subscriptionNumbers = data.SubscriptionNumber.split(",");
        //subscriptionDropdown.append(`<option value="">Select a Subscription</option>`); // Default option

        console.log(subscriptionNumbers);
        // poulate device model with first valid value
        let manager_fnames = getFirstNonEmptyValue(data.ManagerFirstName);
        let firstValidManagerFname =
          manager_fnames || "No Manager First Name Available";
        $(".p_ur_mgr_first input").val(firstValidManagerFname);

        // poulate device model with first valid value
        let manager_lnames = getFirstNonEmptyValue(data.ManagerLastName);
        let firstValidManagerLname =
          manager_lnames || "No Manager Last Name Available";
        $(".p_ur_mgr_last input").val(firstValidManagerLname);

        // poulate device model with first valid value
        let manager_emails = getFirstNonEmptyValue(data.ManagerEmailId);
        let firstValidManagerEmail =
          manager_emails || "No Manager Email Available";
        $(".p_ur_mgr_email input").val(firstValidManagerEmail);

        subscriptionNumbers.forEach(function (number) {
          subscriptionDropdown.append(
            `<option value="${number.trim()}">${number.trim()}</option>`,
          );
        });

        // // Populate Subscription status with first valid value
        // let subscriptionStatus = getFirstNonEmptyValue(data.CarrierStatus);
        // let firstValidSubscriptionStatus = subscriptionStatus || "";
        // $(".subscription_status input").val(firstValidSubscriptionStatus);

        // // Populate cost center dropdown
        // let costCentreDropdown = $("#field_mib3l");
        // costCentreDropdown.empty(); // Clear existing options

        // Populate the hidden field that help to populate other fields in change event (Wireless Mobile Number)
        $("#field_wurdm").val(
          JSON.stringify(
            filterJSON(data, [
              "WirelessCarrier",
              "DeviceModel",
              "CarrierStatus",
              "LOSCostCentre",
            ]),
          ),
        );
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
});
