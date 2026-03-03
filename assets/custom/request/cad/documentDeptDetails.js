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
            url: base_path + 'MerchantRequestSent/getrequestDetails',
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


     function getdocRequestImages() {
      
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
                { title:'id', width:'10%',align:'center',type:'hidden'},
                { type: 'text', title: 'P.O. No. /\n Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Combo / Colour', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Component', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Size Spec \n Code / Fit', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Requirement', width: '8%', align: 'left', readOnly: true },
                { type: 'dropdown', title: 'Purpose', width: '7%', align: 'left', source: PurposeData, readOnly: true },
                { type: 'dropdown', title: 'Category', width: '7%', align: 'left', source: ['New', 'In-line', 'Revised'],readOnly: true },
                { type: 'text', title: 'If Revised or In-line\nPrevious CAD Ref. No.', width: '10%', align: 'center', readOnly: true },
                { type: 'dropdown', title: 'Required\nSize(s)', width: '5%', align: 'left', source: data.sizeData, multiple: true,readOnly: true }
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
            data: data.requestData,
            columns: [
                { type: 'text', title: 'P.O. No. /\n Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Combo / Colour', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Component', width: '8%', align: 'left', readOnly: true },
                { type: 'text', title: 'Size Spec \n Code / Fit', width: '8%', align: 'left', readOnly: true },
                { type: 'dropdown', title: 'Approved & Graded\n Measurement Chart', width: '7%', align: 'left', source: common_dd,readOnly: true },
                { type: 'dropdown', title: 'Complete Artwork', width: '7%', align: 'left', source: common_dd,readOnly: true },
                { type: 'dropdown', title: 'How to Measure\n Details', width: '7%', align: 'left', source: common_dd,readOnly: true },
                { type: 'dropdown', title: 'Buyers Original \nSample or Pattern', width: '7%', align: 'left', source: common_dd,readOnly: true },
                { type: 'dropdown', title: "Buyer's Comments", width: '7%', align: 'left', source: common_dd,readOnly: true },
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
            url: base_path + 'request/Cadrequest/updateCadDepartStatus',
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
                            window.location.href = base_path+"company/mcaduser/cadreceivedlist";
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

    SUMCOL = function(instance, columnId, twoColumn) {
        var total = 0;
        var id = 1;
        for (var j = 0; j < instance.options.data.length; j++) {
            if(twoColumn == 'twoColumn')
            {
                id = 2;
            }
            if (Number(instance.records[j][columnId - id].innerHTML)) {
                total += Number(instance.records[j][columnId - id].innerHTML);
            }
        }
        total = numeral(total).format('0');
        total = (total > 0) ? total : '';
        return total;
    }


    GPWSUMCOL = function(instance, columnId) {
        var total = 0;
        for (var j = 0; j < instance.options.data.length; j++) {
            if (Number(instance.records[j][columnId - 1].innerHTML)) {
                total += Number(instance.records[j][columnId - 1].innerHTML);
            }
        }
        total = numeral(total).format('0.000');
        total = (total > 0) ? total : '';
        return total;
    }

function footer(grid_name, columnlength)
    {
        if(grid_name == 'comboColour')
        {
            return [[ '', '', '', '', '', 'Total Qty.:', '=SUMCOL(TABLE(), COLUMN(), "")', 'Set' ]];
        }
        else if(grid_name == 'poSizeWise')
        {
            let empar = [];
            let position = columnlength - 3;
            for(var i= 1; i<= position; i++)
            {
                empar.push('');
            }
            empar.push('Total Qty.:', '=SUMCOL(TABLE(), COLUMN(), "")', 'Set');
            return [empar];
        }
       
else if (grid_name == 'intakeWise') {
    let empar = [];
    let totalColumns = columnlength;

    let fixedColsBeforeSize = 8; // Columns before size columns
    let lastHiddenColIndex = -1; // Usually 'component_intake_id'

    for (let i = 0; i < totalColumns; i++) {
        if (i === fixedColsBeforeSize) {
            empar.push('Total:'); // Add 'Total:' just before size columns
        } else if (i < fixedColsBeforeSize) {
            empar.push('');
        } else if (i === lastHiddenColIndex) {
            empar.push(''); // Skip hidden field (component_intake_id)
        } else {
            empar.push(`=SUMCOL(TABLE(), ${i})`); // Add total for size + Itemized Qty
        }
    }

    return [empar];
}
        else if(grid_name == 'oe_4thtable')
        {
            return [[ '', '', '', '', '', 'Total Qty.:', '=SUMCOL(TABLE(), COLUMN(), "")', 'Set', '', '', '', '', '']];
        }
        else if(grid_name == 'packing_assort_7')
        {
            let empar = [];
            let position = columnlength - 3;
            for(var i= 1; i<= position; i++)
            {
                empar.push('');
            }
            empar.push('Total Qty: ', '=SUMCOL(TABLE(), COLUMN(), "")', '=SUMCOL(TABLE(), COLUMN(), "")');
            return [empar];
        }
        else if(grid_name == 'packing_assort_8')
        {
            let empar = [];
            let position = columnlength - 2;
            for(var i= 1; i<= position; i++)
            {
                empar.push('');
            }
            empar.push('Total Qty: ', '=SUMCOL(TABLE(), COLUMN(), "")');
            return [empar];
        }
    }

    var activeNav = $("ul.nav-pills > li > a").attr("href").replace("#", "");
    var cad = 0, fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0,
        final_inspection = 0, documentation = 0, checklist = 0;

    if (activeNav == 'order_entry') {
        _call_to_orderEntry();
        // getRemarksNImageDetails();
    }


    function getPacking_details() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getPackingDetails',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                setTimeout(() => {
                    append_packing_details(resData);
                }, 500);
                
            },
            error: function () {
                console.log("Error");
            }
        });
    }


 
    function append_packing_details(data_packing) {
        
        let data = [];
        let packData = data_packing.packingDetails;
        for(let i=0; i < packData.length; i++) {
            data = packData[i];
            let packing_id = data.pck_id;
            let assortment_type= data.assortment_type;
        
            if(assortment_type == "1" || assortment_type == "2" || assortment_type == "3" || assortment_type == "4") {
                // assort_type 1 and 3
                let num_of_item = 0;
                let total_item = 0;
                let prevVal = 0;

                // assort_type 2 and 4
                let total_item_2 = 0;
                $('#packingTables'+packing_id).html('');
                let options = {
                    data: data.data,
                    columns: data.column,
                    minDimensions: [data.column.length, 1],
                    allowDeleteColumn: false,
                    allowInsertRow: true,
                    allowInsertColumn: false,
                    updateTable: function(instance, cell, col, row, val, label, cellName) {
                        let tablelength = instance.jexcel.options.columns.length;
                        if(assortment_type == '1' || assortment_type == '3')
                        {   
                            if(col == 0) {
                                num_of_item = 0;
                            }
                            if (col >= 3 && col < tablelength - 3 ) 
                            {
                                let a = instance.jexcel.options.data[row][col];
                                if(a == '') { 
                                    a = 0;
                                }
                                num_of_item += parseInt(a);
                            }
                            if(col == tablelength - 3) {
                                instance.jexcel.options.data[row][col] = num_of_item;
                                $(cell).text(num_of_item);
                            }
                            if(col == tablelength - 2) {
                                prevVal = instance.jexcel.options.data[row][col];
                            }
                            if(col == tablelength - 1) 
                            {   
                                if(prevVal == '') { 
                                    prevVal = 0;
                                }
                                total_item = parseInt(num_of_item) * parseInt(prevVal);
                                instance.jexcel.options.data[row][col] = total_item;
                                $(cell).text(total_item);
                            }
                        }
                        else if(assortment_type == '2' || assortment_type == '4')
                        {   
                            if(col == 0) {
                                total_item_2 = 0;
                            }
                            if (col >= 3 && col < tablelength - 1 ) 
                            {
                                let a = instance.jexcel.options.data[row][col];
                                if(a == '') { 
                                    a = 0;
                                }
                                total_item_2 += parseInt(a);
                            }
                            
                            if(col == tablelength - 1) 
                            {   
                                instance.jexcel.options.data[row][col] = total_item_2;
                                $(cell).text(total_item_2);
                            }
                        }
                        
                    },
                };

                let k = new Vue({
                    el: '#packingTables'+packing_id,
                    mounted: function () {
                        let spreadsheet = jspreadsheet(this.$el, options);
                        Object.assign(this, spreadsheet);
                    },
                    methods: {
                        submitData: function () {
                            let data = this.getData();
                            let pck_combo_color_id = 0 // ** dummy variable for assort 1 to 4 **
                            updatePackingDetails(data, assortment_type, packing_id, pck_combo_color_id);
                        },
                    }
                });

                $('#savePck'+packing_id +'_btn').click(function (){
                    //k.submitData();

                    if(assortment_type == "1" || assortment_type == "2" ) 
                    {
                        swalWithBootstrapButtons.fire(
                            // *** CONFIRMATION MESSAGE *** //
                            alertMessageFunction('confirmation_save')
                        ).then(function (result) {
                            if (result.value) {
                                k.submitData();
                                cad = 0, fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                            } else if (result.dismiss === Swal.DismissReason.cancel) {
                                // *** CANCELLED MESSAGE *** //
                                swalWithBootstrapButtons.fire(
                                    alertMessageFunction('cancelled')
                                );
                            }
                        });
                    }
                    else {
                        let validate_field = [];
                        let validate_data = k.getData();
                        for(let m=0; m < validate_data.length; m++) {
                            let f_row = validate_data[m];
                            for(let n=0; n < f_row.length; n++) {
                                if(n>=2) {
                                    validate_field.push(n);
                                }
                            }
                        }
                        let optional_validation_field = [];
                        let pendingField = "";
                        let statusCheck = "no";
                        let validatedErrorCount = validateForm(validate_field, validate_data, statusCheck, optional_validation_field, pendingField);

                        if(validatedErrorCount == 0)
                        {
                            swalWithBootstrapButtons.fire(
                                // *** CONFIRMATION MESSAGE *** //
                                alertMessageFunction('confirmation_save')
                            ).then(function (result) {
                                if (result.value) {
                                    k.submitData();
                                    cad = 0, fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                                } else if (result.dismiss === Swal.DismissReason.cancel) {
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
                
            }
            else {
                
                // *** assort type 7 ***
                let num_of_item = 0;
                let total_item = 0;
                let prevVal = 0;
                
                // *** assort type 7 ***
                let num_of_item_8 = 0;

                dataUniqueTable = data.packingTableData;
                for(let j=0; j < dataUniqueTable.length; j++) {
                    data = dataUniqueTable[j];

                    let assort_idd = 'aa'+data.details.pck_id + data.details.enquiry_id + data.details.pck_combo_color_id;
                    $('#packingTables'+assort_idd).html('');
                    let options = {
                        data: data.data,
                        columns: data.column,
                        minDimensions: [data.column.length, 1],
                        allowDeleteColumn: false,
                        allowInsertRow: false,
                        allowInsertColumn: false,
                        footers: footer('packing_assort_'+assortment_type, data.column.length),
                        updateTable: function(instance, cell, col, row, val, label, cellName) {
                            let table_data = instance.jexcel.options.data;
                            let table_column = instance.jexcel.options.columns;
                            if(assortment_type == '5') {
                                if(row == table_data.length - 3 && col >= 3) {
                                    // console.log(row, col)
                                    let calVall = 0;
                                    for(let k=0; k < table_data.length; k++) {
                                        let tbRow = table_data[k];
                                        if(k < table_data.length - 3) {
                                            if(tbRow[col] == "") {
                                                tbRow[col] = 0;
                                            }
                                            calVall += parseInt(tbRow[col]);
                                        }
                                    }
                                    instance.jexcel.options.data[row][col] = calVall;
                                    $(cell).text(calVall);
                                    cell.classList.add('readonly');
                                }
                                if(row == table_data.length - 1 && col >= 3) {
                                    // console.log(row, col)
                                    let calVall = 0;
                                    let a = 0;
                                    let b = 0;
                                    for(let k=0; k < table_data.length; k++) {
                                        let tbRow = table_data[k];
                                        if(k == table_data.length - 3) {
                                            a = tbRow[col];
                                        }
                                        if(k == table_data.length - 2) {
                                            b = tbRow[col];
                                        }
                                    }
                                    if(a == "") {a = 0}
                                    if(b == "") {b = 0}
                                    calVall = parseInt(a) * parseInt(b);
                                    instance.jexcel.options.data[row][col] = calVall;
                                    $(cell).text(calVall);
                                    cell.classList.add('readonly');
                                }
                            }
                            if(assortment_type == '6') {
                                if(row == table_data.length - 1 && col >= 3) {
                                    let calVall = 0;
                                    for(let k=0; k < table_data.length; k++) {
                                        let tbRow = table_data[k];
                                        if(k < table_data.length - 1) {
                                            calVall += parseInt(tbRow[col]);
                                        }
                                    }
                                    instance.jexcel.options.data[row][col] = calVall;
                                    $(cell).text(calVall);
                                    cell.classList.add('readonly');
                                }
                            }
                            if(assortment_type == '7') {
                                //  *** ROW WISE CALCULATION *** //
                                let tablelength = instance.jexcel.options.columns.length;
                                if(col == 0) {
                                    num_of_item = 0;
                                }
                                if (col >= 3 && col < tablelength - 3 ) 
                                {
                                    let a = instance.jexcel.options.data[row][col];
                                    if(a == '') { 
                                        a = 0;
                                    }
                                    num_of_item += parseInt(a);
                                }
                                if(col == tablelength - 3) {
                                    instance.jexcel.options.data[row][col] = num_of_item;
                                    $(cell).text(num_of_item);
                                }
                                if(col == tablelength - 2 ) {
                                    prevVal = instance.jexcel.options.data[row][col];
                                }
                                if(col == tablelength - 1) 
                                {   
                                    if(prevVal == '') { 
                                        prevVal = 0;
                                    }
                                    total_item = parseInt(num_of_item) * parseInt(prevVal);
                                    instance.jexcel.options.data[row][col] = total_item;
                                    $(cell).text(total_item);
                                }
                            }
                            if(assortment_type == '8') {
                                //  *** ROW WISE CALCULATION *** //
                                let tablelength = instance.jexcel.options.columns.length;
                                if(col == 0) {
                                    num_of_item_8 = 0;
                                }
                                if (col >= 3 && col < tablelength - 1 ) 
                                {
                                    let a = instance.jexcel.options.data[row][col];
                                    if(a == '') { a = 0; }
                                    num_of_item_8 += parseInt(a);
                                }
                                if(col == tablelength - 1 ) 
                                {   
                                    instance.jexcel.options.data[row][col] = num_of_item_8;
                                    $(cell).text(num_of_item_8);
                                }
                            }
                        },
                    };

                    let k = new Vue({
                        el: '#packingTables'+assort_idd,
                        mounted: function () {
                            let spreadsheet = jspreadsheet(this.$el, options);
                            Object.assign(this, spreadsheet);
                        },
                        methods: {
                            submitData: function () {
                                let data1 = this.getData();
                                let pck_id = data.details.pck_id;
                                let pck_combo_color_id = data.details.pck_combo_color_id;
                                updatePackingDetails(data1, assortment_type, pck_id, pck_combo_color_id);
                            },
                        }
                    });

                    $('#savePckAss'+assort_idd +'_btn').click(function () {
                        //k.submitData();
                        let validate_field = [];
                        let validate_data = k.getData();
                        // console.log(validate_data);
                        for(let m=0; m < validate_data.length; m++) {
                            let f_row = validate_data[m];
                            for(let n=0; n < f_row.length; n++) {
                                if(n>=3) {
                                    validate_field.push(n);
                                }
                            }
                        }

                        let optional_validation_field = [];
                        let pendingField = "";
                        let statusCheck = "no";
                        let validatedErrorCount = validateForm(validate_field, validate_data, statusCheck, optional_validation_field, pendingField);
                        validatedErrorCount = 0;
                        if(validatedErrorCount == 0)
                        {
                            swalWithBootstrapButtons.fire(
                                // *** CONFIRMATION MESSAGE *** //
                                alertMessageFunction('confirmation_save')
                            ).then(function (result) {
                                if (result.value) {
                                    k.submitData();
                                    cad = 0, fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                                } else if (result.dismiss === Swal.DismissReason.cancel) {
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
                    });

                    
                }
            }

        }
    }


    function get_component_wise_packing() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/get_component_wise_packing',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_component_wise_packing(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function append_component_wise_packing(data) {
        $('#componentWisePackingCodeDetails').html('');
        let component_wise_packing_list = {
            data: data.data,
            columns: [
                { title:'mode', width:'0%',align:'center',type:'hidden'},
                { title:'id', width:'0%',align:'center',type:'hidden'},
                { title: 'P.O. No. / Enq. Ref. No.', width: '8%', align: 'center', readOnly: true },
                { title: 'Combo', width: '8%', align: 'center', readOnly: true },
                { title: 'Component', width: '8%', align: 'center', readOnly: true },
                { title: 'Colour', width: '8%', align: 'center', readOnly: true },
                { title: 'Intake Qty. Per\n Comp. (Nos.)', width: '8%', align: 'center', readOnly: true },
                { title: 'Component Wise\n Packing Code', width: '8%', align: 'center', type: 'dropdown', source: data.packingSource, autocomplete: true, multiple: true },
                { title: 'Packing\n Type', width: '7%', align: 'center', readOnly: true },
            ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var component_wise_packing_list_vm = new Vue({
            el: '#componentWisePackingCodeDetails',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, component_wise_packing_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    update_component_wise_packing(data);
                },
            }
        });
    
        $('#component_wise_packing_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    component_wise_packing_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });
    }


    function getdocRequest() {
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
                append_doc_request(cad_requirement_data);
                append_attach_reference_doc(cad_requirement_data);
            },
            error: function () {
                console.log("Error");
            }
        });
    }


    function append_doc_request(data) {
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
    
    function append_attach_reference_doc(data) {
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
    


     $("ul.nav-pills > li > a").click(function () {
        var currentNav = $(this).attr("href").replace("#", "");
        if (currentNav === 'cad' && cad === 0) {
            cad++;
            _call_to_shipping_details();
            _call_to_road_details();
            _call_to_certification_details();
            _call_to_goods_details();
            _call_to_payment_details();
            getdocRequest();
            getdocRequestImages();
        }else if (currentNav === 'packing' && packing === 0) {
            packing++;
            _call_to_packing();
        } 
    });

     function _call_to_orderEntry() {
        getComboColourDetails(); 
        getPoWiseDeliveryDetails(); 
        get_details_of_consignee_logistics();
        //get_oe_complete_process(); // call complete garment process
    }


     function _call_to_shipping_details() {
        get_shipping_details_of_document(); 
      
       
    }

    function _call_to_road_details() {
        get_road_details_of_document();
       
    }

    function _call_to_certification_details() {
       get_certification_details_of_document();
    }
function _call_to_goods_details() {
       get_goods_details_of_document();
    }

    function _call_to_payment_details() {
       get_payment_details_of_document();
        get_details_of_consignee_logistics();
    }

     function _call_to_packing() {
        getPacking_details(); // call packing details
        get_component_wise_packing(); // call packing common details
    }


    

    

    


     function getComboColourDetails() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getComboColourDetails',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                oe_color_combo_data = JSON.parse(data);
                appendComboColourDetailss(oe_color_combo_data);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function appendComboColourDetailss(data) {
        $('#comboColourSizeSheet').html('');

        
        let combo_color_wise = {
            data: data.data,
            columns: data.column,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
            footers: footer('comboColour', data.column.length),
        
        };

        var combo_color_wise_vm = new Vue({
            el: '#comboColourSizeSheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, combo_color_wise);
                //spreadsheet.setOverflowDrag(true);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    //updateSaveComboColour(data);
                },
            }
        });

    }




     function getPoWiseDeliveryDetails() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getPoWiseDeliveryDetails',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                oe_po_wise_delivery_data = JSON.parse(data);
                append_oe_powisedelivery(oe_po_wise_delivery_data);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function append_oe_powisedelivery(data) {
        $('#poSizeWiseSheet').html('');

        
        let oe_po_wise_delivery = {
            data: data.data,
            columns: data.column,
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
            footers: footer('comboColour', data.column.length),
        
        };

        var combo_color_wise_vm = new Vue({
            el: '#poSizeWiseSheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, oe_po_wise_delivery);
                //spreadsheet.setOverflowDrag(true);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    //updateSaveComboColour(data);
                },
            }
        });
    }


     function get_details_of_consignee_logistics() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getDetailsOfConsigneeLogistics',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_details_of_consignee_logistics(resData);
                append_details_of_consignee_logistics2(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    
    function append_details_of_consignee_logistics(data) {
        console.log(data.importerAgent);
        $('#consignee_details').html('');
        let consignee_details_list = {
            data: data.data,
            columns: [
                { title:'mode', width:'0%',align:'center',type:'hidden'},
                { title:'id', width:'0%',align:'center',type:'hidden'},
                { title: 'P.O. No. / Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { title: 'Consignor / Shipper / Exporter', width: '8%', align: 'left', type: 'dropdown', source: data.consignorAgent,readOnly: true},
                { title: 'Clearing Agent: Name / Address /\n Contact Person  / Mobile No.', width: '8%', align: 'left', type: 'dropdown', source: data.clearingAgent,readOnly: true},
                { title: 'Forwarding Agent: Name / Address /\n Contact Person  / Mobile No.', width: '8%', align: 'left', type: 'dropdown', source: data.forwadingAgent,readOnly: true},
                { title: 'Importer - If other than Consignee: Name /\n Address / Contact Person  / Mobile No.', width: '8%', align: 'left', type: 'dropdown', source: data.importerAgent,readOnly: true},
                { title: 'Consignee: Name / Address / Contact\n Person  / Mobile No.', width: '8%', align: 'left', type: 'left', type: 'dropdown', source: data.consigneeAgent,readOnly: true}
            ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var consignee_details_list_vm = new Vue({
            el: '#consignee_details',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, consignee_details_list);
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

    function append_details_of_consignee_logistics2(data) {
        $('#consignee_details_5').html('');
        let consignee_details_list = {
            data: data.data,
            columns: [
                { title:'mode', width:'0%',align:'center',type:'hidden'},
                { title:'id', width:'0%',align:'center',type:'hidden'},
                { title: 'P.O. No. / Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { title: 'Consignor / Shipper / Exporter', width: '8%', align: 'left', type: 'dropdown', source: data.consignorAgent,readOnly: true},
                { title: 'Clearing Agent: Name / Address /\n Contact Person  / Mobile No.', width: '8%', align: 'left', type: 'dropdown', source: data.clearingAgent,readOnly: true},
                { title: 'Forwarding Agent: Name / Address /\n Contact Person  / Mobile No.', width: '8%', align: 'left', type: 'dropdown', source: data.forwadingAgent,readOnly: true},
                { title: 'Importer - If other than Consignee: Name /\n Address / Contact Person  / Mobile No.', width: '8%', align: 'left', type: 'dropdown', source: data.importerAgent,readOnly: true},
                { title: 'Consignee: Name / Address / Contact\n Person  / Mobile No.', width: '8%', align: 'left', type: 'left', type: 'dropdown', source: data.consigneeAgent,readOnly: true}
            ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var consignee_details_list_vm = new Vue({
            el: '#consignee_details_5',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, consignee_details_list);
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




    function get_shipping_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        data.append('reqId', reqId);
       
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getshippingDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_shipping_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}

function append_shipping_details_of_document(data) {
    console.log(data);

    $('#shipping_details_sheet').html('');

    let fi_statuss = [
        { id: "0", name: 'Pending' },
        { id: "1", name: 'Attached' }
    ];

    /* -----------------------------------------
       Build PO → Combo → Qty / PSC Maps
    ------------------------------------------*/

    let poComboMap = {};
    let poComboQtyMap = {};
    let poComboQtypscMap = {};

    data.att_ref_data.forEach(row => {

        let po    = row[2];
        let combo = row[3];
        let qty   = row[4];
        let psc   = row[5];

        // PO → Combo list
        if (!poComboMap[po]) {
            poComboMap[po] = [];
        }
        if (!poComboMap[po].includes(combo)) {
            poComboMap[po].push(combo);
        }

        // PO → Combo → Qty
        if (!poComboQtyMap[po]) {
            poComboQtyMap[po] = {};
        }
        poComboQtyMap[po][combo] = parseFloat(qty);

        // PO → Combo → PSC
        if (!poComboQtypscMap[po]) {
            poComboQtypscMap[po] = {};
        }
        poComboQtypscMap[po][combo] = psc;

    });

    /* -----------------------------------------
       Grid Configuration
    ------------------------------------------*/

   if (data.finalVal && data.finalVal.length) {

    data.finalVal.forEach(row => {

        let po = row[2];
        let comboValue = row[3]; // stored multi combo string

        if (!po || !comboValue) return;

        // Support comma OR semicolon from DB
        let selectedCombos = comboValue.split(/[,;]+/);

        let totalQty = 0;
        let pscValue = '';

        selectedCombos.forEach(combo => {

            combo = combo.trim();

            let qty = poComboQtyMap[po]?.[combo];
            if (qty) {
                totalQty += parseFloat(qty);
            }

            let psc = poComboQtypscMap[po]?.[combo];
            if (psc) {
                pscValue = psc;
            }

        });

        // Set calculated values
        row[4] = totalQty;   // Sample Qty
        row[6] = pscValue;   // Pcs / Set

    });

    data.data = data.finalVal;
}


    let shipping_details_list = {
        data: data.data,

        columns: [

            { title:'mode', width:'0%', type:'hidden' },
            { title:'Tick Box', width:'3%', type:'checkbox' },

            { title:'P.O. No. /\n Enq. Ref. No.',
              width:'8%',
              align:'center',
              type:'dropdown',
              source: data.uniquePO },

            { title:'combo/colour',
              width:'8%',
              align:'center',
              type:'dropdown',
              source: data.uncombose,
              filter: comboFilter,
              multiple: true },

            { title:'P.O. Qty. /\n Sample Qty.',
              width:'6%',
              align:'center',
              readOnly:true },

            { title:'Shipment\n Qty.', width:'6%', align:'center' },

            { title:'Pcs. / Set',
              width:'6%',
              align:'center',
              readOnly:true },

            { title:'Invoice No.', width:'8%' ,readOnly:true },
            { title:'Date', width:'8%', type:'calendar' },
            { title:'E. Invoice No.', width:'7%', },
            { title:'Date', width:'8%', type:'calendar' },
            { title:'E. Way Bill No.', width:'7%' },
            { title:'Date', width:'8%', type:'calendar' },
            { title:'Freight Insurance\n Policy No.', width:'7%' },
            { title:'Date', width:'8%', type:'calendar' },
            { title:'Packing List Details', width:'8%', type:'dropdown', source: fi_statuss },

            { title:'enquiry_id', width:'0%', type:'hidden' },
            { title:'id', width:'0%', type:'hidden' },
            // { title:'posizewiseid', width:'0%', type:'hidden' }
        ],

        minDimensions: [4, 1],
        allowDeleteColumn: false,
        allowInsertRow: true,
        allowInsertColumn: false,

        /* -----------------------------------------
           ON CHANGE LOGIC
        ------------------------------------------*/

        onchange: function (instance, cell, x, y, value) {

            let sheet = instance.jexcel;

            /* When PO changes */
            if (x == 2) {

                // Clear dependent fields
                sheet.setValueFromCoords(3, y, '', true);
                sheet.setValueFromCoords(4, y, '', true);
                sheet.setValueFromCoords(6, y, '', true);
            }

            /* When Combo changes */
            if (x == 3) {

                let selectedPO = sheet.getValueFromCoords(2, y);

                if (!selectedPO || !value) {
                    sheet.setValueFromCoords(4, y, '', true);
                    sheet.setValueFromCoords(6, y, '', true);
                    return;
                }

                // MULTI SELECT SUPPORT
                let selectedCombos = value.split(';');

                let totalQty = 0;
                let pscValue = '';

                selectedCombos.forEach(combo => {

                    combo = combo.trim();

                    let qty = poComboQtyMap[selectedPO]?.[combo];
                    if (qty) {
                        totalQty += parseFloat(qty);
                    }

                    let psc = poComboQtypscMap[selectedPO]?.[combo];
                    if (psc) {
                        pscValue = psc; // assume same PSC
                    }

                });

                // Set total Qty
                sheet.setValueFromCoords(4, y, totalQty, true);

                // Set PSC
                sheet.setValueFromCoords(6, y, pscValue, true);
            }
        }
    };

    /* -----------------------------------------
       Combo Filter Function
    ------------------------------------------*/

    function comboFilter(instance, cell, c, r, source) {

        let selectedPO = instance.jexcel.getValueFromCoords(c - 1, r);

        if (!selectedPO) return [];

        return source.filter(item =>
            poComboMap[selectedPO]?.includes(item.name)
        );
    }

    /* -----------------------------------------
       Vue Init
    ------------------------------------------*/

    var shipping_details_list_vm = new Vue({
        el: '#shipping_details_sheet',
        mounted: function () {
            let spreadsheet = jexcel(this.$el, shipping_details_list);
            Object.assign(this, spreadsheet);
        },
        methods: {
            submitData: function () {

                let gridData = this.getData();

                gridData.forEach(row => {

                    if (row[3]) {

                        let comboNames = row[3].split(',').map(c => {
                            let obj = data.uncombose.find(o => o.id === c.trim());
                            return obj ? obj.name : c;
                        });

                        row[3] = comboNames.join(',');
                    }
                });

                shipping_document_details_vm(gridData);
            }
        }
    });


     $('#shipping_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    shipping_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    ;

        }
                    })
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });

       $('#Raise_Export_invoice_btn').click(function () {

    // ✅ Get grid data
    let gridData = shipping_details_list_vm.getData();

    // ✅ Filter only checked rows (checkbox column index = 1)
    let checkedRows = gridData.filter(row => row[1] === true);

    // ❌ If no checkbox selected
    if (checkedRows.length === 0) {

        Swal.fire({
            icon: 'warning',
            title: 'No Row Selected',
            text: 'Please select at least one checkbox.'
        });

        return; // stop execution
    }

    // ✅ If at least one selected → show confirmation
    swalWithBootstrapButtons.fire({
        title: 'Are you sure want Raise invoice ?',
        type: 'warning',
        showCancelButton: true,
        scrollbarPadding: false,
        confirmButtonText: 'Yes, do it!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-green mx-2 px-3',
            cancelButton: 'btn btn-red mx-2 px-3'
        }
    }).then(function (result) {

        if (result.value) {

            // ✅ Send only checked rows
            shipping_details_riase_perormance_vm(checkedRows);

            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Operation completed successfully.'
            });

        }
    });

});


}


 

    function append_shipping_details_of_document_old(data) {
        $('#shipping_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let shipping_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '8%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center'},
            { title: 'Pcs. / Set', width: '6%', align: 'center',readOnly: true},
            {title: 'Invoice No.',width: '8%',align: 'center' },
            {title: 'Date',width: '8%',align: 'center' , type: 'calendar', render: safeCalendarRender},
            {title: 'Packing List Details',width: '8%',align: 'center',type: 'dropdown',source: fi_statuss},
            {title: 'E. Invoice No. ',width: '7%',align: 'center',},
            {title: 'Date',width: '8%',align: 'center', type: 'calendar' },
            { title: 'E. Way Bill No. ', width: '7%',align: 'center'}, 
            {title: 'Date',width: '8%',align: 'center' , type: 'calendar'}, 
            { title: 'Freight Insurance\n Policy No. ', width: '7%', align: 'center' },
            {title: 'Date',width: '8%',align: 'center' , type: 'calendar'}, 
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var shipping_details_list_vm = new Vue({
            el: '#shipping_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, shipping_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    shipping_document_details_vm(data);
                },
                
            }
        });



        $('#shipping_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    shipping_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    // Target the currently active tab in the nav-pills
        //     let $active = $('.nav-pills li.active');
        //      let $next = $active.next('li');

        //     if ($next.length) {
        //   $next.find('a[data-toggle="tab"]').tab('show'); // Activate next tab
        //  _call_to_documentation();


        //   }

    // Scroll to the <ul> nav-pills element
        //   setTimeout(function () {
        //   $('html, body').animate({
        //     scrollTop: $('.nav-pills').offset().top - 120 // adjust for sticky headers
        //   }, 500);
        //   }, 300);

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
    function append_shipping_details_of_documentold22(data) {
           console.log("ddddddddd");
        console.log(data);
         console.log("ddddddddd");
        $('#shipping_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let poComboMap = {};

data.att_ref_data.forEach(row => {
    let po = row[2];      // PO number
    let combo = row[3];   // Combo

    if (!poComboMap[po]) {
        poComboMap[po] = [];
    }
    if (!poComboMap[po].includes(combo)) {
        poComboMap[po].push(combo);
    }
});


let poComboQtyMap = {};

data.att_ref_data.forEach(row => {
    let po    = row[2];
    let combo = row[3];
    let qty   = row[4];

    if (!poComboQtyMap[po]) {
        poComboQtyMap[po] = {};
    }

    poComboQtyMap[po][combo] = qty;
});


let poComboQtypscMap = {};

data.att_ref_data.forEach(row => {
    let po    = row[2];
    let combo = row[3];
    let qty   = row[4];
    let psc   = row[5];

    if (!poComboQtypscMap[po]) {
        poComboQtypscMap[po] = {};
    }

    poComboQtypscMap[po][combo] = psc;
});
if (data.finalVal && data.finalVal.length) {
    data.finalVal.forEach(row => {
        let po = row[2];

        // auto-pick combo for this PO
        let combo = poComboMap[po]?.[0] || '';

        row[3] = combo;

        // set qty & psc from maps
        row[4] = poComboQtyMap[po]?.[combo] || '';
        row[6] = poComboQtypscMap[po]?.[combo] || '';
        row[16] = poComboQtypscMap[po]?.[combo] || '';
        
        

    });

    // IMPORTANT: load finalVal into grid
    data.data = data.finalVal;
}

let  comboss=[];
        let shipping_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title: '', width: '3%', align: 'center', type: 'checkbox'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',type: 'dropdown',source: data.uniquePO},
            {title: 'combo/colour',width: '8%',align: 'center',type: 'dropdown',source: data.uncombose,filter:comboFilter,multiple: true },
         
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center'},
            { title: 'Pcs. / Set', width: '6%', align: 'center',readOnly: true},
            {title: 'Invoice No.',width: '8%',align: 'center' },
            {title: 'Date',width: '8%',align: 'center' , type: 'calendar', render: safeCalendarRender},
            {title: 'E. Invoice No. ',width: '7%',align: 'center',},
            {title: 'Date',width: '8%',align: 'center', type: 'calendar' },
            { title: 'E. Way Bill No. ', width: '7%',align: 'center'}, 
            {title: 'Date',width: '8%',align: 'center' , type: 'calendar'}, 
            { title: 'Freight Insurance\n Policy No. ', width: '7%', align: 'center' },
            {title: 'Date',width: '8%',align: 'center' , type: 'calendar'}, 
            {title: 'Packing List Details',width: '8%',align: 'center',type: 'dropdown',source: fi_statuss},
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
             { title:'id', width:'0%',align:'center',type:'hidden'},
            
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
         onchange: function (instance, cell, x, y, value) {

            let sheet = instance.jexcel;

    if (x == 2) { // PO column

        let combos = (poComboMap[value] || []).map(c => ({
            id: c,
            name: c
        }));

        console.log('combos', combos);
        comboss = combos;

       
    }

    if (x == 3) {

        let qtyObj = poComboQtyMap[value];
         let pscsetObj = poComboQtypscMap[value];
          console.log('pscsetObj', pscsetObj);
          //sheet.setValueFromCoords(4, y, qty, true)

          let qty = Object.values(qtyObj)[0];
           let pscset = Object.values(pscsetObj)[0];
          sheet.setValueFromCoords(4, y, qty, true);
          sheet.setValueFromCoords(6, y, pscset, true);
    }

   
    
},

            
            
        };
    
        var shipping_details_list_vm = new Vue({
            el: '#shipping_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, shipping_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    //let data = this.getData();
                    let gridData = this.getData();
                     gridData.forEach(row => {
        let comboId = row[3]; // dropdown stored id

        let obj = data.uncombose.find(o => o.id === comboId);
        if (obj) {
            row[3] = obj.name; // store name
        }
    });
                    shipping_document_details_vm(gridData);
                },
                
            }
        });

function comboFilter(instance, cell, c, r, source) {
        //console.log("comboFilter");
    //console.log(comboss);
    //return source.filter(item => item.name == 'Combo - 1');
    let selectedPO = instance.jexcel.getValueFromCoords(c - 1, r);

    if (!selectedPO) {
        return [];
    }

    // source example:
    // [{id:'Combo - 1', name:'Combo - 1'}, {id:'Combo - 2', name:'Combo - 2'}]

    // Filter ONLY combos that belong to this PO
    let filtered = source.filter(item => {
        return poComboMap[selectedPO]?.includes(item.name);
    });

    // ✅ If only one combo → show only that
    if (filtered.length == 1) {
        return filtered;
    }

    // ✅ If multiple combos → still return filtered list
    return filtered;
    }

        $('#shipping_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    shipping_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    ;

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

   




function shipping_document_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));  
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('reqId', reqId);
      
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateshippingdetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function shipping_details_riase_perormance_vm(data) {
        //alert('ddddd');
        let dataform = new FormData();
        console.log(data);
        dataform.append('data', JSON.stringify(data));  
        dataform.append('enquiry_id', enquiry_id);
        dataform.append('reqId', reqId);
        let checkedRows = data.filter(row => row[1] === true);

    if (checkedRows.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Row Selected',
            text: 'Please select at least one checkbox.'
        });
        return;
    }

    // ✅ Get PO from first checked row
    let poNumber = checkedRows[0][2];
  

    console.log("Selected PO:", poNumber);

        let encEnqId   = encodeURIComponent(btoa(enquiry_id));
let encReqId   = encodeURIComponent(btoa(reqId));
let encPo      = encodeURIComponent(btoa(poNumber));

window.location.href = base_path +
    'request/Documentrequest/Shipmentinvoice/' +
    encEnqId + '/' +
    encReqId + '/' +
    encPo;
        //alert(reqId);
        // let request = $.ajax({
        //     type: "POST",
        //     url: base_path + 'request/Documentrequest/Shipmentinvoice/',
        //     data: dataform,
        //     processData: false,
        //     contentType: false,
        //     cache: false,
        //     success: function (data) {
        //         _call_to_final_inspection();
        //         unsaved = false;
        //     },
        //     error: function () {
        //         console.log("Error");
        //     }
        // });
    }


    ///start  road transport
    function get_road_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getroadDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_road_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_road_details_of_document(data) {
        $('#road_transport_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let road_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '9%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true },
            {title: 'Shipment\n Qty.',width: '6%',align: 'center',},
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Transporter: Name ',width: '14%',align: 'center',},
            {title: 'Transporter: Address ',width: '14%',align: 'center',},
            {title: 'Vehicle No.',width: '7%',align: 'center',},
            {title: 'Driver Name',width: '7%',align: 'center',},
            {title: 'Driver \n Mobile No.',width: '7%',align: 'center',},  
            {title: 'Connecting \n Port Name ',width: '7%',align: 'center',},
            {title: 'Vehicle Start \n Date & Time',width: '10%',align: 'center', type: 'calendar', options: {
        format: 'DD-MM-YYYY HH:mm',
        time: true
    }},
            {title: 'Goods Handover \n Date & Time',width: '10%',align: 'center', type: 'calendar', options: {
        format: 'DD-MM-YYYY HH:mm',
        time: true
            }},
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var road_details_list_vm = new Vue({
            el: '#road_transport_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, road_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    road_document_details_vm(data);
                },
                
            }
        });



        $('#road_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    road_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    // Target the currently active tab in the nav-pills
        //     let $active = $('.nav-pills li.active');
        //      let $next = $active.next('li');

        //     if ($next.length) {
        //   $next.find('a[data-toggle="tab"]').tab('show'); // Activate next tab
        //  _call_to_documentation();


        //   }

    // Scroll to the <ul> nav-pills element
        //   setTimeout(function () {
        //   $('html, body').animate({
        //     scrollTop: $('.nav-pills').offset().top - 120 // adjust for sticky headers
        //   }, 500);
        //   }, 300);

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


function road_document_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateroaddetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    ///end  Road transport

     ///**********start  certification detail ************/// 
    function get_certification_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getcertificationDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_certification_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_certification_details_of_document(data) {
        $('#certification_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let certification_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '8%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center',},
            { title: 'Pcs. / Set', width: '6%', align: 'center',readOnly: true},
            {title: 'Cert. of Origin \n Ref. No.  ',width: '8%',align: 'center', },
            {title: 'Date',width: '8%',align: 'center', type: 'calendar'},
            {title: 'Inspection Cert. \n Ref. No.',width: '8%',align: 'center',},
            {title: 'Date ',width: '7%',align: 'center',type: 'calendar' },
            {title: 'Customs Shipping \n Bill Ref. No.',width: '8%',align: 'center',},
             {title: 'Date ',width: '7%',align: 'center',type: 'calendar'},
            { title: 'Bill Of Exchange  \n Ref. No. ', width: '7%',align: 'center',}, 
            {title: 'Date',width: '8%',align: 'center', type: 'calendar'}, 
            { title: 'Letter of Under-taking \n Ref. No. ', width: '7%', align: 'center',  },
            {title: 'Date',width: '8%',align: 'center',type: 'calendar',}, 
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var certification_details_list_vm = new Vue({
            el: '#certification_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, certification_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    certification_document_details_vm(data);
                },
                
            }
        });



        $('#certification_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    certification_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    // Target the currently active tab in the nav-pills
        //     let $active = $('.nav-pills li.active');
        //      let $next = $active.next('li');

        //     if ($next.length) {
        //   $next.find('a[data-toggle="tab"]').tab('show'); // Activate next tab
        //  _call_to_documentation();


        //   }

    // Scroll to the <ul> nav-pills element
        //   setTimeout(function () {
        //   $('html, body').animate({
        //     scrollTop: $('.nav-pills').offset().top - 120 // adjust for sticky headers
        //   }, 500);
        //   }, 300);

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


function certification_document_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updatecertificationdetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }

     ///**********End  certification detail ************/// 
      ///**********start  goods detail ************/// 
    function get_goods_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getgoodsDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_goods_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_goods_details_of_document(data) {
        $('#goods_details_sheet').html('');
         let fi_statuss = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'Attached' }
          
        
        ];
        let goods_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            { title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            { title: 'Combo / Colour', width: '8%', align: 'center', readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment Qty.',width: '6%',align: 'center',},
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Goods Recd. Note\n Ref. No. ', width: '8%',align: 'center',},
             {title: 'Date ', width: '8%',align: 'center', type: 'calendar', },
            {title: 'GRN Received From',width: '8%',align: 'center',},
            {title: 'E Mail ID /\n Mobile No.',width: '7%', align: 'center', },
            {title: 'Bill of Lading \n Ref. No. ',width: '7%',align: 'center',},  
            {title: 'Date ',width: '7%',align: 'center',type: 'calendar',},  
            {title: 'BL Received From',width: '7%', align: 'center',},
            {title: 'E Mail ID /\n Mobile No.',width: '7%',align: 'center',},
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var goods_details_list_vm = new Vue({
            el: '#goods_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, goods_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    goods_document_details_vm(data);
                },
                
            }
        });



        $('#goods_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    goods_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    // Target the currently active tab in the nav-pills
        //     let $active = $('.nav-pills li.active');
        //      let $next = $active.next('li');

        //     if ($next.length) {
        //   $next.find('a[data-toggle="tab"]').tab('show'); // Activate next tab
        //  _call_to_documentation();


        //   }

    // Scroll to the <ul> nav-pills element
        //   setTimeout(function () {
        //   $('html, body').animate({
        //     scrollTop: $('.nav-pills').offset().top - 120 // adjust for sticky headers
        //   }, 500);
        //   }, 300);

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


function goods_document_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updategoodsdetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }

     ///**********End  goods detail ************/// 


     ///**********start  document payment detail ************/// 
    function get_payment_details_of_document() {
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getpaymentDetailsOfDocument',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_payment_details_of_document(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }
function safeCalendarRender(instance, cell, col, row, value) {

    // If value exists, NEVER override
    if (value && value !== '') {
        return value;
    }

    // Empty cell → show icon (only visual hint)
    cell.innerHTML = '<i class="fa fa-calendar" style="color:#bbb;"></i>';
    return '';
}
    
    function append_payment_details_of_document(data) {
        $('#payment_details_sheet').html('');
         let doc_submission = [
           { 'id': "0", 'name': 'Direct to Consignee' },
           { 'id': "1", 'name': 'Through Bank' }
          
        
        ];

        //  let list_doc_sent = [
        //    { 'id': "0", 'name': 'Invoice' },
        //    { 'id': "1", 'name': 'Packing List' },
        //    { 'id': "2", 'name': 'Bill of Lading' },
        //    { 'id': "3", 'name': 'Certificate of Origin' },
        //    { 'id': "4", 'name': 'Insurance' },
        //    { 'id': "5", 'name': 'Inspection Certificate' },
        //    { 'id': "6", 'name': 'Customs Shipping Bill' },
        //    { 'id': "7", 'name': 'Bill of Exchange' },
        //    { 'id': "8", 'name': 'Letter of Undertaking If Any' },
          
        
        // ];

        let bill_cleared = [
           { 'id': "0", 'name': 'Pending' },
           { 'id': "1", 'name': 'cleared' }
          
        
        ];
        let payment_details_list = {
            data: data.data,
            columns: [
            { title:'mode', width:'0%',align:'center',type:'hidden'},
            { title:'id', width:'0%',align:'center',type:'hidden'},
            {title: 'P.O. No. /\n Enq. Ref. No.',width: '8%',align: 'center',readOnly: true},
            {title: 'Combo / Colour',width: '8%',align: 'center',readOnly: true},
            {title: 'P.O. Qty. /\n Sample Qty.',width: '6%',align: 'center',readOnly: true},
            {title: 'Shipment\n Qty.',width: '6%',align: 'center', },
            {title: 'Pcs. / Set',width: '6%',align: 'center',readOnly: true},
            {title: 'Document\n Submission Mode',width: '8%',align: 'center',type: 'dropdown',source: doc_submission},
            {title: 'List of Documents\n Sent or Submitted',width: '12%',align: 'center',type: 'dropdown',source: data.export_document},
            {title: 'Airway Bill No.',width: '7%',align: 'center',},
            {title: 'Date',width: '7%',align: 'center',type: 'calendar'},  
            {title: 'Bill Cleared Status\n By Consignee',width: '7%',align: 'center',type: 'dropdown',source: bill_cleared},
            {title: 'Date',width: '7%',align: 'center',type: 'calendar'},
            { title:'enquiry_id', width:'0%',align:'center',type:'hidden'},
        ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
        };
    
        var payment_details_list_vm = new Vue({
            el: '#payment_details_sheet',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, payment_details_list);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    payment_document_details_vm(data);
                },
                
            }
        });



        $('#payment_document_details_btn').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    payment_details_list_vm.submitData();
                    fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        if (result.isConfirmed) {
    // Target the currently active tab in the nav-pills
        //     let $active = $('.nav-pills li.active');
        //      let $next = $active.next('li');

        //     if ($next.length) {
        //   $next.find('a[data-toggle="tab"]').tab('show'); // Activate next tab
        //  _call_to_documentation();


        //   }

    // Scroll to the <ul> nav-pills element
        //   setTimeout(function () {
        //   $('html, body').animate({
        //     scrollTop: $('.nav-pills').offset().top - 120 // adjust for sticky headers
        //   }, 500);
        //   }, 300);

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

//     let paymentTableCount = 0;
// let paymentTables = [];

// function createPaymentTable(data) {

//     paymentTableCount++;

//     let tableId = 'payment_table_' + paymentTableCount;

//     // Create NEW table div every time
//     $('#payment_details_sheet').append(`
//         <div class="mb-4 border p-2">
//             <div id="${tableId}" class="table-responsive"></div>
//         </div>
//     `);

//     let doc_submission = [
//         { id: "0", name: 'Direct to Consignee' },
//         { id: "1", name: 'Through Bank' }
//     ];

//     let bill_cleared = [
//         { id: "0", name: 'Pending' },
//         { id: "1", name: 'Cleared' }
//     ];

//     let options = {
//         data: data || [],
//         columns: [
//             { title:'mode', type:'hidden' },
//             { title:'id', type:'hidden' },
//             { title:'P.O. No. / Enq. Ref. No.', readOnly:true },
//             { title:'Combo / Colour', readOnly:true },
//             { title:'P.O. Qty / Sample Qty', readOnly:true },
//             { title:'Shipment Qty' },
//             { title:'Pcs / Set', readOnly:true },
//             { title:'Document Submission Mode', type:'dropdown', source: doc_submission },
//             { title:'List of Documents', type:'dropdown', source: data?.export_document || [] },
//             { title:'Airway Bill No' },
//             { title:'Date', type:'calendar' },
//             { title:'Bill Cleared Status', type:'dropdown', source: bill_cleared },
//             { title:'Date', type:'calendar' },
//             { title:'enquiry_id', type:'hidden' }
//         ],
//         allowInsertRow: true,
//         allowInsertColumn: false
//     };

//     let table = jexcel(document.getElementById(tableId), options);
//     paymentTables.push(table);
// }

// $('#add_payment_btn').on('click', function () {
//     alert('click');
//     createPaymentTable([]); // creates same table again
// });


function payment_document_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updatepaymentdetails',
            data: dataform,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                _call_to_final_inspection();
                unsaved = false;
            },
            error: function () {
                console.log("Error");
            }
        });
    }

     ///**********End  document payment detail ************/// 






     $('#backbtns').click(function () {
    window.location.href = base_path + 'company/mdocumentuser/documentqueuelist';
});


            $('.order-entry.btnNext').click(function () {
                $('.nav-tabs.order-entry > .active').next('li').find('a').trigger('click');
            });

            $('.order-entry.btnPrevious').click(function () {
                $('.nav-tabs.order-entry > .active').prev('li').find('a').trigger('click');
            });
    
});