<style>
.modal-overlay {
  display: none;
  position: fixed;
  z-index: 9999;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
}

.modal-content {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  max-width: 600px;
  width: 90%;
  position: relative;
  animation: fadeIn 0.3s ease-in-out;
  margin: 12% auto;
  text-align: center;
  font-weight:500;
}

.modal-close {
  position: absolute;
  top: 15px;
  right: 20px;
  font-size: 24px;
  cursor: pointer;
}
.modal-content h5 {
    padding: 0;
    margin: 0;
    font-weight: 500;
    font-size: 17px;
}

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}

</style>

<script>
jQuery(document).ready(function($) {
  // Open modal
  $('.emailUs').on('click', function(e) {
    e.preventDefault();
    $('#contactModal').fadeIn();
  });

  // Close modal on close button
  $('.modal-close').on('click', function() {
    $('#contactModal').fadeOut();
  });

  // Close modal when clicking outside the modal content
  $(window).on('click', function(e) {
    if ($(e.target).is('#contactModal')) {
      $('#contactModal').fadeOut();
    }
  });
});
</script>
<div class="callToActions">
Need Additional Help? <a class="button chatWithUs" href="https://stratixcorp.service-now.com/$sn-va-web-client-app.do?sysparm_branding_key=paylocity&sysparm_topic=0014430a3b11f2186eed675aa5e45af2&sysparm_skip_load_history=true
" target="_blank">Click to Chat with us</a> 
<a class="button emailUs" href="">Contact Us</a>
</div>

<div id="contactModal" class="modal-overlay">
  <div class="modal-content">
    <span class="modal-close">×</span>
    <div class="contact-section">
  <div class="contact-block">
    <h5><strong><a href="tel:18008188395" style="color:#F14023; text-decoration: underline;">Call Us:</a></strong></h5>
    <p style="color:#333; padding-top: 2px; margin: 0;">888-729-5624</p>
  </div>

  <div class="contact-block" style="margin-top: 20px;">
    <h5>
      <strong><a href="mailto:paylocity.support@managewireless.com" style="color:#F14023; text-decoration: underline;">
        Email Us:
      </h5></strong>
      <span style="color: #333; margin-left: 5px; text-decoration: none;">
        paylocity.support@managewireless.com
      </span>
    </p>
  </div>
</div>

   
  </div>
</div>
<?php do_action('fluid_edge_get_footer_template');




