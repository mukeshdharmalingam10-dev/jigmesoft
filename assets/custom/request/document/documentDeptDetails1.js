$(document).ready(function () {
   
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
        
        if(mode == "selecterror") {
            return {
                title: 'Warning',
                text: "Please select atleast one requirement",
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
    function getCadRequest() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('reqId', reqId);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'MerchantRequestSent/getdocrequestDetails',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                cad_requirement_data = JSON.parse(data);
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
            url: base_path + 'MerchantRequestSent/getcadrequestImages',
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
    
    // *********************************************************************************************************************************** 
    // ATTACHMENT REFERENCE ENDS HERE 
    // ***********************************************************************************************************************************
    

    $('#getValues').click(function () {
        
        $('.herr').hide();
        if($('#req_status').val() == "" || $('#req_status').val() == null ) {
            $('#err_req_status').html("Select request type");
            $('#err_req_status').show();
        } 
        // else if($('#dep_remarks').val() == "" || $('#dep_remarks').val() == null ) {
        //     $('#err_dep_remarks').html("Fill cad note");
        //     $('#err_dep_remarks').show();
        // }
        else {
            swalWithBootstrapButtons.fire(
                // *** CONFIRMATION MESSAGE *** //
                alertMessageFunction('confirmation_save')
            ).then(function (result) {
                if (result.value) {
                    let cData = cadRequest_vm.getData();
                    updateFunction(cData);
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

    function updateFunction(data) {

        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('request_id', reqId);
        dataform.append('req_status', $('#req_status').val());
        dataform.append('dep_remarks', $('#dep_remarks').val());
        
        let request = $.ajax({
            type: "POST",
            url: base_path + 'request/Cadrequest/updateDocDepartStatus',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let fdata = JSON.parse(data);
                console.log(fdata.status);
                //alert(fdata.status);
                if(fdata.status == "success") 
                {
                    // *** SAVED MESSAGE *** //
                    swalWithBootstrapButtons.fire(
                        alertMessageFunction('saved')
                    ).then((okay)=>{
                        if(okay)
                        {
                            window.location.href = base_path+"company/mdocumentuser/documentqueuelist";
                        }
                    });
                }
            },
            error: function () {
                console.log("Error");
            }
        });
    }
    
    let bom1Upload = $("#bom1ImageUpload").uploadFile({
        dragDrop: true,
        multiple: true,
        // url:base_path+'merchant/enqFileUpload',
        returnType: "json",
        fileName: "myFile",
        allowedTypes: allowedFileTypes,
        // dynamicFormData:function () {
        //     return {'id':GlbInsertId};
        // },
        autoSubmit: false
    });

    $("#bom1ImageUpload").change(function () {
        var BrnId = $(this).val();
        // console.log(BrnId);
    });

    
});