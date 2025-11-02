$(document).ready(function() {
   const phoneRgx = /^\+?\d+$/;

   $('#address').on('input', function (){
      let value = $(this).val();
      if(value != ''){
         $(this).siblings('label').fadeIn(500)
      }else{
         $(this).siblings('label').fadeOut(500)
      }
   });
   $('#opt-address').on('input', function (){
      let value = $(this).val();
      if(value != ''){
         $(this).siblings('label').fadeIn(500)
      }else{
         $(this).siblings('label').fadeOut(500)
      }
   })
   $('#phone').on('input', function (){
      let value = $(this).val()
      if(value != ''){
         $(this).siblings('label').fadeIn(500)
      }else{
         $(this).siblings('label').fadeOut(500)
      }
   })
   document.querySelectorAll('input[name="payment"]').forEach(function(radio) {
      radio.addEventListener('change', function() {
         document.querySelectorAll('.radio-button-zone').forEach(function(zone) {
            zone.classList.remove('check-zone');
         });

         document.querySelectorAll('.-info').forEach(function(info) {
            info.classList.remove('z-show');
         });
         if (this.checked) {
            this.closest('.radio-button-zone').classList.add('check-zone');
            $(this).closest('.radio-button-zone').siblings('.-info').addClass('z-show')
         }
      });
   });

   $(document).on('submit', 'form', function (e) {
      let isValid = true
      if($('#address').val().trim() == '') {
         isValid = false;
         $('#address').closest('.checkout-form-group').addClass('error');
         setTimeout(function () {
            $('#address').closest('.checkout-form-group').removeClass('error');
         },1500);
      }
      if($('#phone').val().trim() == '' || phoneRgx.test($('#phone').val().trim()) == false ) {
         isValid = false;
         $('#phone').closest('.checkout-form-group').addClass('error');
         setTimeout(function () {
            $('#phone').closest('.checkout-form-group').removeClass('error');
         },1500)
      }
      if (!isValid) {
         e.preventDefault();
      }
   })
});