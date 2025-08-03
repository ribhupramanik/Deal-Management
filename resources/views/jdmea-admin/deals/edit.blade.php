@include('jdmea-admin.include.header')
@include('jdmea-admin.include.navbar')
@include('jdmea-admin.include.sidebar')
@include('jdmea-admin.include.breadcrumbs')

<div class="vd_title-section clearfix">
    <div class="vd_panel-header"
        style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
        <h1 style="margin: 0;">Create New Deal</h1>
        <a href="{{ route('deals_view') }}" class="custom_btnn">Back</a>
    </div>
</div>

<div class="vd_content-section clearfix">

    <div class="panel widget light-widget">
        <div class="panel-body">

            <form class="form-horizontal" id="dealForm" action="{{ route('deals.update', $deal->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    {{-- Text Inputs --}}
                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Invoice Raised To</label>
                        </div>
                        <input type="text" name="invoice_raised_to"
                            value="{{ old('invoice_raised_to', $deal->invoice_raised_to) }}"
                            class="frm_box_style validate-text">
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Invoice Raised By</label>
                        </div>
                        <input type="text" name="invoice_raised_by"
                            value="{{ old('invoice_raised_by', $deal->invoice_raised_by) }}"
                            class="frm_box_style validate-text">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-4">
                        <div class="label-wrapper">
                            <label class="control-label">Bill Amount ₹</label>
                        </div>
                        <input type="number" name="bill_amount" value="{{ old('bill_amount', $deal->bill_amount) }}"
                            class="frm_box_style validate-number">
                    </div>
                    <div class="col-md-4">
                        <div class="label-wrapper">
                            <label class="control-label">Discounted Amount ₹</label>
                        </div>
                        <input type="number" name="discounted_amount"
                            value="{{ old('discounted_amount', $deal->discounted_amount) }}"
                            class="frm_box_style validate-number">
                    </div>

                    <div class="col-md-4">
                        <div class="label-wrapper">
                            <label class="control-label">Bill Number</label>
                        </div>
                        <input type="text" name="bill_number" value="{{ old('bill_number', $deal->bill_number) }}"
                            class="frm_box_style validate-text">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Deal Maturity Date</label>
                        </div>
                        <input type="date" name="deal_maturity_date" {{ old('deal_maturity_date', $deal->deal_maturity_date) }} class="form-control validate-required">
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Investment Risk Percentage</label>
                        </div>
                        <input type="number" step="0.01" name="investment_risk_percentage"
                            value="{{ old('investment_risk_percentage', $deal->investment_risk_percentage) }}"
                            class="form-control validate-number">
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Company Profile</label>
                        </div>
                        <textarea name="company_profile" class="text_area_style validate-textarea"
                            rows="4">{{ old('company_profile', $deal->company_profile) }}</textarea>
                    </div>
                </div>
                <div class="form-group">
                    {{-- Selects --}}
                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Exporter Turn Over</label>
                        </div>
                        <select name="exporter_turn_over_1"
                            class="form-controlchosen-select frm_box_style validate-required">
                            <option value="">Select</option>
                            <option value="Low" {{ old('exporter_turn_over_1', $deal->exporter_turn_over_1) == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('exporter_turn_over_1', $deal->exporter_turn_over_1) == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('exporter_turn_over_1', $deal->exporter_turn_over_1) == 'High' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label class="control-label">Exporter Turn Over</label>
                        </div>
                        <select name="exporter_turn_over_2"
                            class="form-controlchosen-select frm_box_style validate-required">
                            <option value="">Select</option>
                            <option value="Low" {{ old('exporter_turn_over_2', $deal->exporter_turn_over_2) == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('exporter_turn_over_2', $deal->exporter_turn_over_2) == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('exporter_turn_over_2', $deal->exporter_turn_over_2) == 'High' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    {{-- File Uploads --}}
                    <div class="col-md-6 mb-3 mgbt-xs-10">
                        <div class="label-wrapper">
                            <label>Upload Bill (PDF)</label>
                        </div>
                        <div class="cursor-upload">
                            <input type="file" id="upload_bill" name="upload_bill"
                                class="inputfile inputfile-1 validate-pdf" accept=".pdf">
                            <label class="more-imgs" for="upload_bill">Click Here To Upload <img
                                    src="{{asset('jdmea-admin/img/upload.png')}}" alt=""></label>
                        </div>
                        <div class="uploads-images">
                            <span class="file-name text-primary d-block mt-2" id="upload_bill_name"></span>
                            @if(isset($deal->upload_bill))
                                @if(isset($deal->upload_bill))
                                    <p class="mt-1">
                                        <span class="text-primary d-block">
                                            Previous File:
                                            <a href="{{ asset('storage/' . $deal->upload_bill) }}" target="_blank"
                                                class="text-primary">
                                                {{ basename($deal->upload_bill) }}
                                            </a>
                                        </span>
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 mb-3 mgbt-xs-10">
                        <div class="label-wrapper">
                            <label>Upload Cheque (PDF)</label>
                        </div>
                        <div class="cursor-upload">
                            <input type="file" id="upload_cheque" name="upload_cheque"
                                class="inputfile inputfile-1 validate-pdf" accept=".pdf">
                            <label class="more-imgs" for="upload_cheque">Click Here To Upload <img
                                    src="{{asset('jdmea-admin/img/upload.png')}}" alt=""></label>
                        </div>
                        <div class="uploads-images">
                            <span class="file-name text-primary d-block mt-2" id="upload_cheque_name"></span>
                            @if(isset($deal->upload_cheque))
                                @if(isset($deal->upload_cheque))
                                    <p class="mt-1">
                                        <span class="text-primary d-block">
                                            Previous File:
                                            <a href="{{ asset('storage/' . $deal->upload_cheque) }}" target="_blank"
                                                class="text-primary">
                                                {{ basename($deal->upload_cheque) }}
                                            </a>
                                        </span>
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 mb-3 mgbt-xs-10">
                        <div class="label-wrapper">
                            <label>Upload Exporter Profile (PDF)</label>
                        </div>
                        <div class="cursor-upload">
                            <input type="file" id="upload_exporter_profile" name="upload_exporter_profile"
                                class="inputfile inputfile-1 validate-pdf" accept=".pdf">
                            <label class="more-imgs" for="upload_exporter_profile">Click Here To Upload <img
                                    src="{{asset('jdmea-admin/img/upload.png')}}" alt=""></label>
                        </div>
                        <div class="uploads-images">
                            <span class="file-name text-primary d-block mt-2" id="upload_exporter_profile_name"></span>
                            @if(isset($deal->upload_exporter_profile))
                                @if(isset($deal->upload_exporter_profile))
                                    <p class="mt-1">
                                        <span class="text-primary d-block">
                                            Previous File:
                                            <a href="{{ asset('storage/' . $deal->upload_exporter_profile) }}" target="_blank"
                                                class="text-primary">
                                                {{ basename($deal->upload_exporter_profile) }}
                                            </a>
                                        </span>
                                    </p>
                                @endif

                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="label-wrapper">
                            <label>Upload QR Code (JPG/PNG)</label>
                        </div>
                        <div class="cursor-upload">
                            <input type="file" id="upload_qr_code" name="upload_qr_code"
                                class="inputfile inputfile-1 validate-image" accept=".jpg,.jpeg,.png">
                            <label class="more-imgs" for="upload_qr_code">Click Here To Upload <img
                                    src="{{asset('jdmea-admin/img/upload.png')}}" alt=""></label>
                        </div>
                        <div class="uploads-images">
                            <img id="qrPreview" src="#" alt="QR Preview"
                                style="display:none; margin-top:10px; max-height:150px;">
                            @if(isset($deal->upload_qr_code))
                                <p class="text-muted mt-1">Previous File:
                                    <a href="{{ asset('storage/' . $deal->upload_qr_code) }}" target="_blank"
                                        class="text-primary">
                                        {{ basename($deal->upload_qr_code) }}
                                    </a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12 mgbt-xs-5">
                        <button type="submit" class="btn vd_bg-green vd_white">Save</button>
                    </div>
                </div>
        </div>
        </form>
    </div>
</div>
</div>

@include('jdmea-admin.include.footer')

{{-- jQuery Validation Script --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#dealForm').on('submit', function (e) {
        let isValid = true;

        // Clear all previous error messages
        $('.error-message').remove();

        // Helper to show error
        function showError(input, message) {
            $(input).addClass('is-invalid');
            $('<div class="error-message text-danger mt-1">' + message + '</div>').insertAfter(input);
            isValid = false;
        }

        // Validate text fields (max 100 chars)
        $('.validate-text').each(function () {
            const value = $(this).val().trim();
            if (!value) {
                showError(this, 'This field is required.');
            } else if (value.length > 100) {
                showError(this, 'Maximum 100 characters allowed.');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Validate number fields (max 100 digits)
        $('.validate-number').each(function () {
            const value = $(this).val().trim();
            if (!value) {
                showError(this, 'This field is required.');
            } else if (value.length > 100) {
                showError(this, 'Maximum 100 digits allowed.');
            } else if (!$.isNumeric(value)) {
                showError(this, 'Only numeric values allowed.');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Validate select and other required fields
        $('.validate-required').each(function () {
            if (!$(this).val()) {
                showError(this, 'This field is required.');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Validate textarea (max 500 chars)
        $('.validate-textarea').each(function () {
            const value = $(this).val().trim();
            if (!value) {
                showError(this, 'This field is required.');
            } else if (value.length > 500) {
                showError(this, 'Maximum 500 characters allowed.');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Validate PDF file inputs
        $('.validate-pdf').each(function () {
            const file = this.files[0];
            if (!file) {
                showError(this, 'Please upload a PDF file.');
            } else if (file.type !== "application/pdf") {
                showError(this, 'Only PDF files are allowed.');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Validate QR image file
        const qrInput = $('input[name="upload_qr_code"]');
        const qrFile = qrInput[0].files[0];
        if (!qrFile) {
            showError(qrInput, 'Please upload a QR code image.');
        } else if (!['image/jpeg', 'image/png'].includes(qrFile.type)) {
            showError(qrInput, 'Only JPG or PNG images are allowed.');
        } else {
            qrInput.removeClass('is-invalid');
        }

        if (!isValid) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $(".is-invalid").first().offset().top - 100
            }, 500);
        }
    });

    // QR Code Preview
    $('input[name="upload_qr_code"]').on('change', function () {
        const file = this.files[0];
        if (file && ['image/jpeg', 'image/png'].includes(file.type)) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#qrPreview').attr('src', e.target.result).show();
                // Hide previous QR info when new file selected
                $('#upload_qr_code').closest('.uploads-images').find('.text-muted').hide();
            };
            reader.readAsDataURL(file);
        } else {
            $('#qrPreview').hide();
        }
    });

    $('input[type="file"]').on('change', function () {
        const fileName = this.files[0] ? this.files[0].name : '';
        const spanId = '#' + this.id + '_name';

        // Show newly selected file below previous file (append instead of replace)
        if (fileName) {
            $(spanId).html('<span class="text-success">New File: ' + fileName + '</span>');
        }
    });
</script>

<style>
    .is-invalid {
        border-color: red !important;
    }

    .error-message {
        font-size: 1.2rem;
    }
</style>