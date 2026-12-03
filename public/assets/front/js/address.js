$(document).ready(function () {
    
    
    /** SUBMIT ADDRESS FORM */
    $('#saveAddressBtn').on('click', function (e) {
        e.preventDefault();

        // Clear previous error states
        $('#addAddressForm input, #addAddressForm select').removeClass('is-invalid');

        let isValid = true;

        // Validate required fields
        const requiredFields = [
            { name: 'country', selector: '#country', invalidValue: 'Country/Region' },
            { name: 'firstname', selector: 'input[name="firstname"]' },
            { name: 'lastname', selector: 'input[name="lastname"]' },
            { name: 'address', selector: 'input[name="address"]' },
            { name: 'state', selector: '#state', invalidValue: 'State' },
            { name: 'city', selector: '#city', invalidValue: 'City' },
            { name: 'postal_code', selector: 'input[name="postal_code"]' },
            { name: 'phone', selector: 'input[name="phone"]' },
        ];

        requiredFields.forEach(field => {
            const $el = $(field.selector);
            const value = $el.val().trim();
            if (!value || (field.invalidValue && value === field.invalidValue)) {
                $el.addClass('is-invalid');
                isValid = false;
            }
        });

        // Additional validation for PIN and phone
        const pin = $('input[name="postal_code"]').val().trim();
        const phone = $('input[name="phone"]').val().trim();

        if (!/^\d{5,6}$/.test(pin)) {
            $('input[name="postal_code"]').addClass('is-invalid');
            isValid = false;
        }

        if (!/^\d{10}$/.test(phone)) {
            $('input[name="phone"]').addClass('is-invalid');
            isValid = false;
        }

        if (isValid) {
            const formData = new FormData(document.getElementById('addAddressForm'));
        
            fetch('/save-user-address', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert('Something went wrong. Please check your input.');
                }
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                alert('Something went wrong. Please try again later.');
            });
        }
    });



    /** CLOSE POPUP FOR ADDRESS ADD/EDIT */
    $('#cancelAddressBtn').on('click', function () {
        $('#add-address').modal('hide');
    });



    /* Billing Address country */
    $('#country').on('change', function () {
        var countryId = $(this).val();
        var selectedStateId = null;
        getCityState(countryId,selectedStateId,'state','State');
    });


    
    $('#state').on('change', function () {    
        var stateId = $(this).val();
        var selectedCityId = null;
        getCityState(stateId,selectedCityId,'city','City');
    });


    $(document).on('input', 'input[name="postal_code"]', function() {
        let $input = $(this);
        let value = $input.val().replace(/\D/g, '').slice(0, 6);
        $input.val(value);

        if (value.length === 6) {
            let $form = $input.closest('form');
            $.ajax({
                url: `/get-pincode?pincode=${value}`,
                type: 'GET',
                dataType: 'json',
                success(resp) {
                    if (resp.status === 'success') {                        
                        $form.find('[name="country"]').val(resp.data.country_id);
                        let stateId = ($form.find('[name="state"]').length)?$form.find('[name="state"]').attr('id') : $form.find('[name="state_id"]')?.attr('id');
                        let cityId = ($form.find('[name="city"]').length)?$form.find('[name="city"]').attr('id') : $form.find('[name="city_id"]')?.attr('id');
                        getCityState(resp.data.country_id, resp.data.state_id, stateId, 'State');
                        getCityState(resp.data.state_id, resp.data.city_id, cityId, 'City');
                    }
                },
                error() {
                    //console.error('Error fetching postal code data.');
                    $form.find('[name="state"]').val('')
                    $form.find('[name="city"]').val('')
                }
            });
        }
    });


    function getCityState(stateCountryId, selectedId, elementId, type='State'){
        if (stateCountryId) {
            let url = '/get-states/' + stateCountryId;
            if(type == 'City'){
                url = '/get-cities/' + stateCountryId;
            }
            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    var options = '<option value="">Select '+type+'</option>';
                    $.each(response, function (index, cityState) {
                        var selected = (cityState.id == selectedId) ? 'selected' : '';
                        options += '<option value="' + cityState.id + '" ' + selected + '>' + cityState.name + '</option>';
                    });
                    $('#'+elementId).html(options);
                }
            });
        } else {
            $('#'+elementId).html('<option value="">Select '+type+'</option>');
        }
    }
    
    // Edit address case.
    $(document).on('change', '.editState', function () {
        var stateId = $(this).val();
        var selectedCityId = null; // dynamically set if needed
        getCityState(stateId,selectedCityId,'editCity','City');
        
        /* if (stateId) {
            $.ajax({
                url: '/front/get-cities/' + stateId,
                type: 'GET',
                success: function (response) {
                    var options = '<option value="">Select City</option>';
                    $.each(response, function (id, name) {
                        var selected = (id == selectedCityId) ? 'selected' : '';
                        options += '<option value="' + id + '" ' + selected + '>' + name + '</option>';
                    });
                    $('.editCity').html(options);
                }
            });
        } else {
            $('.editCity').html('<option value="">Select City</option>');
        } */
    });

    
    $('.edit-address-btn').on('click', function () {
        const addressId = $(this).data('id');

        $.ajax({
                url: 'get-user-address/' + addressId,
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    
                    //console.log(response);
                    // Populate fields
                    $('#editAddressForm select[name="country"]').val(response.country);
                    $('#editAddressForm input[name="firstname"]').val(response.firstname);
                    $('#editAddressForm input[name="lastname"]').val(response.lastname);
                    $('#editAddressForm input[name="address"]').val(response.address);
                    $('#editAddressForm input[name="addressSecond"]').val(response.addressSecond);
                    $('#editAddressForm select[name="state"]').val(response.state);
                    $('#editAddressForm select[name="city"]').html(`<option value="${response.city}" selected>${response.city_name}</option>`);
                    $('#editAddressForm input[name="postal_code"]').val(response.postal_code);
                    $('#editAddressForm input[name="phone"]').val(response.phone);
                    $('#editAddressForm input[name="addressId"]').val(response.address_id);
    
                    $('#editAddressForm input[name="address_place_type"][value="' + response.address_place_type + '"]').prop('checked', true);

                    if(response?.states){
                        let stateOptions = '<option value="">Select State</option>';
                        $.each(response.states, function (index, state) {
                            let selected = (state.id == response.state) ? 'selected' : '';
                            stateOptions += '<option value="' + state.id + '" ' + selected + '>' + state.name + '</option>';
                        });
                        $('#editAddressForm select[name="state_id"]').html(stateOptions);
                    } else {
                        $('#editAddressForm select[name="state_id"]').val(response.state);
                    }
                    if(response?.cities){
                        let cityOptions = '<option value="">Select City</option>';
                        $.each(response.cities, function (index, city) {
                            let selected = (city.id == response.city) ? 'selected' : '';
                            cityOptions += '<option value="' + city.id + '" ' + selected + '>' + city.name + '</option>';
                        });
                        $('#editAddressForm select[name="city"]').html(cityOptions);
                    } else {
                        $('#editAddressForm select[name="city"]').val(response.city);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong while fetching address.');
                }
            });
        });

    $('.updateAddress').on('click', function () {
        if($(this).is(':checked')){
                let dType = $(this).data('type');
                var addressId = $(this).val();
                if(!addressId || addressId == '' || addressId == 0){
                    toastr.error('Invalid address selected.');
                    return;
                }                
                $.ajax({
                    url: '/set-primary-address',
                    type: 'POST',
                    data: { type: dType, addressId: addressId },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Required for Laravel
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success('Address successfully set as primary!');
                        } else {
                            toastr.error(response.message || 'Failed to update address type.');
                        }
                    },
                    error: function (xhr) {
                        toastr.error('Something went wrong. Please try again.');
                    }
                });
            }        
        });

    $('#updateAddressBtn').on('click', function (e) {
        e.preventDefault();

        // Clear previous errors
        $('#editAddressForm input, #editAddressForm select').removeClass('is-invalid');
        $('.error-msg').remove();
    
            // let isValid = true;
    
            // const requiredFields = [
            //     { name: 'country', selector: '#country', invalidValue: 'Country/Region' },
            //     { name: 'firstname', selector: 'input[name="firstname"]' },
            //     { name: 'lastname', selector: 'input[name="lastname"]' },
            //     { name: 'address', selector: 'input[name="address"]' },
            //     { name: 'state', selector: '#state', invalidValue: 'State' },
            //     { name: 'city', selector: '#city', invalidValue: 'City' },
            //     { name: 'pinCode', selector: 'input[name="pinCode"]' },
            //     { name: 'phone', selector: 'input[name="phone"]' }
            // ];
    
            // // Validate each field
            // requiredFields.forEach(field => {
            //     const el = $(field.selector);
            //     const val = el.val()?.trim();
    
            //     if (!val || (field.invalidValue && val === field.invalidValue)) {
            //         el.addClass('is-invalid');
            //         el.after('<span class="error-msg text-danger">This field is required.</span>');
            //         isValid = false;
            //     }
            // });
    
            // // Validate radio button
            // if (!$('input[name="address_place_type"]:checked').val()) {
            //     $('input[name="address_place_type"]').last().closest('.inner_check_box')
            //         .append('<span class="error-msg text-danger d-block mt-2">Please select address type.</span>');
            //     isValid = false;
            // }
    
            // if (!isValid) return;
    
            // Serialize form data
            const formData = $('#editAddressForm').serialize();
            
            console.log(formData);
    
            // AJAX submission
            $.ajax({
                url: '/update-address', // Change to your actual route
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Required for Laravel
                },
                success: function (response) {
                    if (response.success) {
                        alert('Address updated successfully!');
                        $('#edit-address').modal('hide');
                        // Optionally reload address list
                        location.reload();
                    } else {
                        alert(response.message || 'Failed to update address.');
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong. Please try again.');
                }
            });
        });
    
    // Cancel button action
    $('#cancelAddressBtn').on('click', function () {
        $('#edit-address').modal('hide');
    });
    
    // Copy to clipboard
    $('#copyBtn').on('click', function () {
        const btn = this;
        const textToCopy = btn.textContent;
    
        // Copy to clipboard
        navigator.clipboard.writeText(textToCopy).then(function () {
            // Change background and title
            btn.style.backgroundColor = 'green';
            btn.title = 'Copied!';
    
            // Optionally reset after 2 seconds
            setTimeout(() => {
                btn.style.backgroundColor = ''; // Revert to original
                btn.title = 'Click to copy';
            }, 2000);
        }).catch(function (err) {
            console.error('Copy failed', err);
        });
    });
});

