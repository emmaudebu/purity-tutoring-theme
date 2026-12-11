/**
 * Purity Tutoring Form Scripts
 */
jQuery(document).ready(function($) {
    let currentCalDate = new Date();
    let selectedDate = '';
    const today = new Date();
    today.setHours(0,0,0,0);

    const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

    function renderCalendar(year, month) {
        const $calDays = $('#ptf-cal-days');
        const $calTitle = $('#ptf-cal-month-year');
        
        $calDays.empty();
        $calTitle.text(monthNames[month] + ' ' + year);

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        // Add empty cells for days before the 1st of the month
        for (let i = 0; i < firstDay; i++) {
            $calDays.append('<div class="ptf-calendar-day ptf-empty"></div>');
        }

        // Add days of the month
        for (let i = 1; i <= daysInMonth; i++) {
            const dateObj = new Date(year, month, i);
            const formattedDate = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(i).padStart(2, '0');
            
            let classes = 'ptf-calendar-day';
            
            // Only allow selection of today and future dates
            if (dateObj >= today) {
                classes += ' ptf-has-schedule'; // reuse this class for hover state/clickability
                
                if (formattedDate === selectedDate) {
                    classes += ' ptf-selected';
                }
            } else {
                classes += ' ptf-past-date';
            }
            
            let dayHtml = '<div class="' + classes + '" data-date="' + formattedDate + '">' + 
                          '<div class="ptf-day-number">' + i + '</div>' + 
                          '</div>';
                      
            $calDays.append(dayHtml);
        }
    }

    // Initial render
    renderCalendar(currentCalDate.getFullYear(), currentCalDate.getMonth());

    $('#ptf-cal-prev').on('click', function() {
        currentCalDate.setMonth(currentCalDate.getMonth() - 1);
        renderCalendar(currentCalDate.getFullYear(), currentCalDate.getMonth());
    });

    $('#ptf-cal-next').on('click', function() {
        currentCalDate.setMonth(currentCalDate.getMonth() + 1);
        renderCalendar(currentCalDate.getFullYear(), currentCalDate.getMonth());
    });

    // Handle clicking a day on the calendar
    $(document).on('click', '.ptf-calendar-day.ptf-has-schedule', function() {
        const dateStr = $(this).data('date');
        selectedDate = dateStr;
        
        // Update UI selection
        $('.ptf-calendar-day').removeClass('ptf-selected');
        $(this).addClass('ptf-selected');
        
        // Set hidden input
        $('#ptf_preferred_date').val(dateStr);
        
        // Remove error highlight if present
        $('.ptf-calendar').removeClass('ptf-error-highlight');
    });

    $('input[name="program_id"]').on('change', function() {
        // Remove error highlight if present
        $('.ptf-programs').removeClass('ptf-error-highlight');
    });

    $('#ptf-booking-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $submitBtn = $('#ptf-submit-btn');
        const $msg = $('#ptf-form-message');
        
        // Custom Validation
        let errors = [];
        
        // Validate Program Selection
        if ($('input[name="program_id"]:checked').length === 0) {
            errors.push('Please select a program.');
            $('.ptf-programs').addClass('ptf-error-highlight');
        } else {
            $('.ptf-programs').removeClass('ptf-error-highlight');
        }

        // Validate Date Selection
        if (!$('#ptf_preferred_date').val()) {
            errors.push('Please select a preferred date from the calendar.');
            $('.ptf-calendar').addClass('ptf-error-highlight');
        } else {
            $('.ptf-calendar').removeClass('ptf-error-highlight');
        }

        if (errors.length > 0) {
            $msg.addClass('error').html('<strong>Wait!</strong><br>' + errors.join('<br>')).show();
            return;
        }

        $submitBtn.prop('disabled', true).text('Sending...');
        $msg.hide().removeClass('success error');

        const formData = $form.serialize() + '&action=ptf_submit_form&nonce=' + ptf_ajax.nonce;

        $.ajax({
            url: ptf_ajax.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $form.find('input[type="text"], input[type="email"], input[type="tel"], textarea').val('');
                    $form.find('input[type="radio"], input[type="checkbox"]').prop('checked', false);
                    $submitBtn.text('Submit Request');
                    
                    // Reset calendar selection
                    selectedDate = '';
                    $('#ptf_preferred_date').val('');
                    $('.ptf-calendar-day').removeClass('ptf-selected');
                    
                    if (response.data && response.data.redirect_url) {
                        $msg.addClass('success').html('<strong>Success!</strong><br>Redirecting to WhatsApp...').show();
                        window.location.href = response.data.redirect_url;
                    } else {
                        $msg.addClass('success').html('<strong>Success!</strong><br>Thank you! Your request has been received.<br>Our enrollment team will contact you shortly.').show();
                    }
                    
                } else {
                    $msg.addClass('error').text(response.data || 'Something went wrong. Please try again.').show();
                    $submitBtn.prop('disabled', false).text('Submit Request');
                }
            },
            error: function() {
                $msg.addClass('error').text('Something went wrong. Please try again or contact us directly on WhatsApp.').show();
                $submitBtn.prop('disabled', false).text('Submit Request');
            }
        });
    });
});
