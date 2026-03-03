$(document).ready(function () {
   

    var cadRequest_vm = '';
    var cadReference_vm = '';
    var selectCount = 0;
    getCadRequest();
    getCadRequestImages();

    var swalWithBootstrapButtons = Swal.mixin({
        buttonsStyling: false
    });
    
    function alertMessageFunction(mode) {
        if(mode === 'confirmation_save') {
            return {
                title: 'Are you sure want to \n save the details ?',
                text: "If you save You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                scrollbarPadding: false,
                confirmButtonText: 'Yes, do it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true,
                customClass: {
                    'confirmButton': 'btn btn-green mx-2 px-3',
                    'cancelButton': 'btn btn-red mx-2 px-3'
                }
            }
        }

        if(mode == "saved") {
            return {
                title: 'Saved!',
                text: 'Operation completed successfully.',
                type: 'success',
                icon: 'success',
                customClass: {
                    'confirmButton': 'btn btn-info px-5'
                }
            }
        }
        
        if(mode == "cancelled") {
            return {
                title: 'Cancelled',
                text: 'Cancelled successfully.',
                type: 'error',
                icon: 'error',
                customClass: {
                    'confirmButton': 'btn btn-secondary px-5'
                }
            }
        }
        
        if(mode == "validation_error") {
            return {
                title: 'Warning',
                text: "Please fill all free text and select fields",
                icon: 'warning',
                confirmButtonText: 'OK',
                customClass: {
                    'confirmButton': 'btn btn-secondary px-5'
                }
            }
        }
    }

    // *********************************************************************************************************************************** 
    // CAD REQUEST STARTS HERE 
    // ***********************************************************************************************************************************
    
    var requirementData = [];
    var requirementReferenceData = [];

    function getCadRequest() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('reqId', reqId);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'management/getdocrequestDetails',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                cad_requirement_data = JSON.parse(data);
                $('#req_type').val(cad_requirement_data.req_data[0].req_type);
                $('#req_type').trigger('change');
                $('#req_date').val(cad_requirement_data.req_data[0].req_date);
                $('#cutoff_date').val(cad_requirement_data.req_data[0].cutoff_date);
                $('#merchant_note').val(cad_requirement_data.req_data[0].merchant_note);

                if(cad_requirement_data.req_data[0].auth_status == '')
                {
                    cad_requirement_data.req_data[0].auth_status = 0;
                }
                $('#auth_status').val(cad_requirement_data.req_data[0].mgmt_approval);
                $('#auth_status').trigger('change');
                $('#auth_type').val(cad_requirement_data.req_data[0].auth_type);
                $('#auth_type').trigger('change');
                $('#auth_by').val(cad_requirement_data.req_data[0].auth_name);
                $('#auth_date').val(cad_requirement_data.req_data[0].auth_date);
                $('#mgmt_remark').val(cad_requirement_data.req_data[0].mgmt_remark);
                
                append_cad_request(cad_requirement_data);
                append_attach_reference(cad_requirement_data);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function getCadRequestImages() {
        $('.ImageView').html('');
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('reqId', reqId);
        data.append('type', 'doc_request');
        let request = $.ajax({
            type: "POST",
            url: base_path + 'MerchantRequestSent/getdocrequestImages',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                imageJSON = $.parseJSON(data);
                  let subscriberId = imageJSON.subscriber_id;
                 
                for (let i = 0; i < imageJSON.images.length; i++) {
                    $('.ImageView').append(
                       '<li class="file-viwer-jig">'+
                            '<div style="padding: 10px 0;">'+
                                '<div class="ajax-file-upload-filename">'+imageJSON.images[i].image_url+'</div>'+
                                '<div class="upload-action-btn">'+
                                    '<a href='+base_path+'uploads/request/document/'+subscriberId+'/'+imageJSON.images[i].image_url+' title="Download" download>'+
                                        '<i class="fa fa-download fa-lg" aria-hidden="true"></i>'+
                                    '</a>'+
                                    '<a href='+base_path+'uploads/request/document/'+subscriberId+'/'+imageJSON.images[i].image_url+' target="_blank" title="Open in New Tab">'+
                                        '<i class="fa fa-file fa-lg" aria-hidden="true"></i>'+
                                    '</a>'+
                                   
                                '</div>'+
                            '</div>'+
                        '</li>'
                    );               
                }
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function append_cad_request(data) {
        $('#cadRequest').html('');
        let dd = [], updatedRow = '', index = '', nVal = '';
        let PurposeData = [ 'Costing', 'FCC - Sample', 'FCC - Bulk', 'Cutting - Sample', 'Cutting - Bulk', 'Bit Cutting - Sample',
            'Bit Cutting - Bulk', 'Others' ];
        let list = {
            data: data.data,
            columns: [
                { title:'mode', width:'0%',align:'center',type:'hidden'},
                { title: 'P.O. No. / Enq. Ref. No.', width: '5%', align: 'left', readOnly: true },
                { title: 'Consignor / Shipper / Exporter', width: '8%', align: 'left', type: 'dropdown', source: data.consignorAgent,readOnly: true},
                { title: 'Clearing Agent: Name / Address /\n Contact Person  / Mobile No.', width: '12%', align: 'left', type: 'dropdown', source: data.clearingAgent,readOnly: true},
                { title: 'Forwarding Agent: Name / Address /\n Contact Person  / Mobile No.', width: '12%', align: 'left', type: 'dropdown', source: data.forwadingAgent,readOnly: true},
                { title: 'Importer - If other than Consignee: Name /\n Address / Contact Person  / Mobile No.', width: '15%', align: 'left', type: 'dropdown', source: data.importerAgent,readOnly: true},
                { title: 'Consignee: Name / Address / Contact\n Person  / Mobile No.', width: '12%', align: 'left', type: 'left', type: 'dropdown', source: data.consigneeAgent,readOnly: true}
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: false,
            allowInsertColumn: false,
        };

        cadRequest_vm = new Vue({
            el: '#cadRequest',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            }
        });
    }

    // *********************************************************************************************************************************** 
    // CAD REQUEST ENDS HERE 
    // ***********************************************************************************************************************************
    
    
    // *********************************************************************************************************************************** 
    // ATTACHMENT REFERENCE STARTS HERE 
    // **********************************************************************************************************************************
    
    function append_attach_reference(data) {
        let common_dd = [
            {id: '1', name: 'Attached'}, 
            {id: '2', name: 'Pending'}, 
            {id: '3', name: 'N.A.'}, 
        ];
        $('#attachReference').html('');
        let list = {
           data: data.requestData1,
             columns: [
                { title:'id', width:'10%',align:'center',type:'hidden'},
                { type: 'text', title: 'P.O. No. /\n Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Combo / Colour', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'P.O. No. /\n Sample qty.', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Psc. / Set', width: '8%', align: 'left', readOnly: true },
                { type: 'dropdown', title: 'buyers Original P.O. Details', width: '7%', align: 'left', source: common_dd },
                { type: 'dropdown', title: 'P.O.Wise Packing details', width: '7%', align: 'left', source: common_dd },
                { type: 'dropdown', title: 'Buyers Comments', width: '7%', align: 'left', source: common_dd },
         ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: false,
            allowInsertColumn: false,
        };

        cadReference_vm = new Vue({
            el: '#attachReference',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
        });
    }
    
    $('#getValues').click(function () {
        $('.herr').hide();
           if($('#auth_status').val() == "" || $('#auth_status').val() == null ) {
            $('#err_auth_status').html("Select authorization status");
            $('#err_auth_status').show();
        } 
        else if($('#auth_type').val() == '' || $('#auth_type').val() == null) {
            $('#err_auth_type').html('Select auth status');
            $('#err_auth_type').show();
        }
        else if($('#mgmt_remark').val() == ''){
            $('#err_mgmt_remark').html('Fill management remark');
            $('#err_mgmt_remark').show();
        }
        else {
            swalWithBootstrapButtons.fire(
                // *** CONFIRMATION MESSAGE *** //
                alertMessageFunction('confirmation_save')
            ).then(function (result) {
                if (result.value) {
                    updateFunction();
                } 
                else if (result.dismiss === Swal.DismissReason.cancel) {
                    // *** CANCELLED MESSAGE *** //
                    swalWithBootstrapButtons.fire(
                        alertMessageFunction('cancelled')
                    );
                }
            });
        }
    });

    function updateFunction() {
        let dataform = new FormData();
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('request_id', reqId);
        dataform.append('auth_status', $('#auth_status').val());
        dataform.append('auth_type', $('#auth_type').val());
        dataform.append('mgmt_remark', $('#mgmt_remark').val());

        let request = $.ajax({
            type: "POST",
            url: base_path + 'management/updateCadAuthorization',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                // *** SAVED MESSAGE *** //
                swalWithBootstrapButtons.fire(
                    alertMessageFunction('saved')
                ).then(okay => {
                    if(okay) 
                    {
                        window.location.href = base_path + 'management/document';
                    }
                });
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    // *********************************************************************************************************************************** 
    // CAD REQUEST ENDS HERE 
    // ***********************************************************************************************************************************
    
});