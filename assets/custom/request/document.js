$(document).ready(function () {
  
    var cadRequest_vm = '';
    var cadReference_vm = '';
    var selectCount = 0;
    get_details_of_consignee_logistics();
    get_attachment_document();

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

    function validateForm(validateField, dataValue ) {
        let errorCount = 0;
        for (let i = 0; i < dataValue.length; i++) {
            for(let j = 0; j < validateField.length; j++) {
                let col = validateField[j]
                if(dataValue[i][col] == "") {
                    errorCount++;
                }
            }
        }
        return errorCount;
    }

    // *********************************************************************************************************************************** 
    // CAD REQUEST STARTS HERE 
    // ***********************************************************************************************************************************
    
    var requirementData = [];
    var requirementReferenceData = [];
    let table_data = [];
    let sourcing_result = [];
    let copy_sourcing_result = [];



    function get_details_of_consignee_logistics() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getDetailsOfConsigneeLogistics_doc_request',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_consignee_logistics(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    
    function append_details_of_consignee_logistics(data) {
        $('#consignee_details').html('');
        let list = {
            data: data.data,
            columns: [
                { title:'mode', width:'0%',align:'center',type:'hidden'},
                { title:'id', width:'0%',align:'center',type:'hidden'},
                { type: 'checkbox', title: 'Mark', width: '3%', align: 'left' },
                { title: 'P.O. No. / Enq. Ref. No.', width: '5%', align: 'left', readOnly: true },
                { title:'idd', width:'0%',align:'center',type:'hidden'},
                { title:'idd', width:'0%',align:'center',type:'hidden'},
                { title:'idd', width:'0%',align:'center',type:'hidden'},
                { title: 'Consignor / Shipper / Exporter', width: '8%', align: 'left', type: 'dropdown', source: data.consignorAgent,readOnly: true},
                { title: 'Clearing Agent: Name / Address /\n Contact Person  / Mobile No.', width: '12%', align: 'left', type: 'dropdown', source: data.clearingAgent,readOnly: true},
                { title: 'Forwarding Agent: Name / Address /\n Contact Person  / Mobile No.', width: '12%', align: 'left', type: 'dropdown', source: data.forwadingAgent,readOnly: true},
                { title: 'Importer - If other than Consignee: Name /\n Address / Contact Person  / Mobile No.', width: '15%', align: 'left', type: 'dropdown', source: data.importerAgent,readOnly: true},
                { title: 'Consignee: Name / Address / Contact\n Person  / Mobile No.', width: '12%', align: 'left', type: 'left', type: 'dropdown', source: data.consigneeAgent,readOnly: true}
           
            ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
             onchange: function(instance, cell, col, row, val, label, cellName) {
                if(col == 2) 
                {
                    //getReferenceValue(list.data[row], val);
                    if(val === true) {
                        getReferenceValue(list.data[row], val);
                    } else {
                        remove_row(list.data[row]);
                    }
                }
                
            },

/*************  ✨ Windsurf Command 🌟  *************/
              updateTable: function(instance, cell, col, row, val, label, cellName) {

                  if(col == 2) 
                {
                    //getReferenceValue(list.data[row], val);
                    // if(val === true) {
                    //     $(cell).addClass('readonly');
                    // }
                }
              },
// /*******  b7aac139-9a0d-43dd-a262-de6640632e46  *******/
        };


    
         cadRequest_vm = new Vue({
            el: '#consignee_details',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    consignee_details_vm(data);
                },
            }
        });

        
    }


     function get_attachment_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getattachmentDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_attachment_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

     function append_attachment_document(data) {
        $('#document_attachment_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' },
           { 'id': "2", 'name': 'N.A' }
          
        
        ];
        let road_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '9%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true },
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Buyers Orginal P.O.Details ',width: '14%',align: 'center',type: 'dropdown',source: fi_statuss},
            {title: 'P.O. Wise Packing Details ',width: '14%',align: 'center',type: 'dropdown',source: fi_statuss},
            {title: 'Buyers Comments',width: '7%',align: 'center',type: 'dropdown',source: fi_statuss},
           
           
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var doc_attchment_details_list_vm = new Vue({
            el: '#document_attachment_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, road_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    document_attachment_details_vm(data);
                },
                
            }
        });



        $('#document_ref_attachment_details_btn').click(function () {
            alert('click');
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    doc_attchment_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
   
        }
                    })
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });
    }

    function document_attachment_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updatedocument_attachment',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                //_call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }



 function getReferenceValue(data, status) {
   

        if(status === true) {
            let emparr = [];
            let length = data.length;
            for(let i=0; i < data.length; i++) {
                if(i < length-5) {
                    emparr.push(data[i])
                }
            }
            for(let i=0; i < 3; i++) {
                emparr.push("")
            }
            
            requirementData.push(emparr);
            selectCount = selectCount+1;
            
        }
        else {
            selectCount = selectCount-1;
            // requirementData = requirementData.filter(function(e) { if(e[0]!== data[0]) return e  })
            for(var i=0;i<requirementData.length;i++)
            {
            // console.log(requirementData[i]);
            if(data[0]==requirementData[i][0])
            {
                
                requirementData.splice(i,1);

            }
        }
        }
        console.log(requirementData);
        append_attach_reference(requirementData);
         
        
    }
    

    function append_attach_reference(requirementData) {
        console.log(requirementData);
        let data = requirementData;
        let common_dd = [
            {id: '1', name: 'Attached'}, 
            {id: '2', name: 'Pending'}, 
            {id: '3', name: 'N.A.'}, 
        ];
        $('#attachReference').html('');
        let list = {
            data: data,
            columns: [
                { title:'id', width:'10%',align:'center',type:'hidden'},
                { type: 'hidden', title: 'Mark', width: '8%', align: 'left' },
                { title:'id', width:'0%',align:'center',type:'hidden'},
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

        if(selectCount <= 0) {
            swalWithBootstrapButtons.fire(
                alertMessageFunction('selecterror')
            );
        }
        else {
            
            let req_data = cadRequest_vm.getData();
            let ref_data = cadReference_vm.getData();
            console.log('rpavi');
            console.log(ref_data);
             console.log(req_data);
               console.log('rpavi');
            req_data = req_data.filter(function(e) { if(e[2] === true) return e })
            // console.log(req_data);
            let validate_filed_1 = [7,8];
            //let validatedErrorCount_1 = validateForm(validate_filed_1, req_data);
            // console.log(validatedErrorCount_1);
            
            let validate_filed_2 = [6,7,8,9,10];
            let validatedErrorCount_2 = validateForm(validate_filed_2, ref_data);
            // console.log(validatedErrorCount_2);

            $('.herr').hide();
            if($('#req_type').val() == "" || $('#req_type').val() == null ) {
                $('#err_req_type').html("Select request type");
                $('#err_req_type').show();
            } 
            else if($('#merchant_note').val() == "" || $('#merchant_note').val() == null ) {
                $('#err_merchant_note').html("Fill merchant note");
                $('#err_merchant_note').show();
            }
            else if(validatedErrorCount_2 == 0) {
                swalWithBootstrapButtons.fire(
                    // *** CONFIRMATION MESSAGE *** //
                    alertMessageFunction('confirmation_save')
                ).then(function (result) {
                    if (result.value) {
                        let req_empArr = [];
                        for(let i=0; i < req_data.length; i++) {
                            let data_a = req_data[i];
                            let decEmpAr = [];
                            for(let j=0; j < data_a.length; j++) {
                                if(j == 0) {
                                    decEmpAr.push(data_a[j]);
                                }
                                if(j == 1) {
                                    decEmpAr.push(data_a[j]);
                                }
                                if(j == 3) {
                                    decEmpAr.push(data_a[j]);
                                }
                               
                            }
                            req_empArr.push(decEmpAr);
                        }

                        let ref_empArr = [];
                        for(let i=0; i < ref_data.length; i++) {
                            let data_a = ref_data[i];
                            let decEmpAr = [];
                            for(let j=0; j < data_a.length; j++) {
                                if(j == 0) {
                                    decEmpAr.push(data_a[j]);
                                }
                                if(j >= 7) {
                                    decEmpAr.push(data_a[j]);
                                }
                            }
                            ref_empArr.push(decEmpAr);
                        }

                        let finalArray = [];
                        for(let i=0; i < req_empArr.length; i++)  {
                            const arr1 = req_empArr[i];
                            const arr2 = ref_empArr[i];
                            const conArr = arr1.concat(arr2);
                            finalArray.push(conArr);
                        }

                        updateFunction(finalArray);
                    } 
                    else if (result.dismiss === Swal.DismissReason.cancel) {
                        // *** CANCELLED MESSAGE *** //
                        swalWithBootstrapButtons.fire(
                            alertMessageFunction('cancelled')
                        );
                    }
                });
            }
            else {
                // *** VALIDATION ERROR MESSAGE *** //
                swalWithBootstrapButtons.fire(
                    alertMessageFunction('validation_error')
                )
            }
        }
    });

    let reqId = '';

    function updateFunction(finalData) {
          console.log('finalData');
        console.log(finalData);
          console.log('finalData');
        
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(finalData));
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('req_type', $('#req_type').val());
        dataform.append('cutoff_date', $('#cutoff_date').val());
        dataform.append('merchant_note', $('#merchant_note').val());

        let request = $.ajax({
            type: "POST", 
            url: base_path + 'request/Cadrequest/createdocumentRequest',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                data = JSON.parse(data);
                // getCadRequest();
                // // *** SAVED MESSAGE *** //
                if(data.status == "success")
                {
                    reqId = data.requestId;
                    if(CADUpload.seletedFiles == 0)
                    {
                        swalWithBootstrapButtons.fire(
                            alertMessageFunction('saved')
                        ).then(okay => {
                            if(okay)
                            {
                                window.location.href = base_path + 'MerchantRequestSent/cad';
                            }
                        });
                    }
                    else {
                        CADUpload.startUpload();
                    }
                }
            },
            error: function () {
                console.log("Error");
            }
        });

    }
    
    let type = 'doc_request';

    let CADUpload = $("#reqCADImageUpload").uploadFile({
        dragDrop: true,
        multiple: true,
        url:base_path+'request/cadrequest/uploadDOCReqImages',
        returnType: "json",
        fileName: "myFile",
        allowedTypes: allowedFileTypes,
        dynamicFormData:function () {
            return {
                enquiry_id: enquiry_id,
                type: type,
                request_id: reqId,
            };
        },
        afterUploadAll:function () {
            swalWithBootstrapButtons.fire(
                alertMessageFunction('saved')
            ).then(okay => {
                if(okay)
                {
                    window.location.href = base_path + 'MerchantRequestSent/document';
                }
            });
        },
        autoSubmit: false
    });

     // *********************************************************************************************************************************** 
    // CAD REQUEST ENDS HERE 
    // ***********************************************************************************************************************************
     $("#reqCADImageUpload").change(function () {
        var BrnId = $(this).val();
        // console.log(BrnId);
    });
});