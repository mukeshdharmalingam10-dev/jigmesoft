$(document).ready(function () {

    get_final_inspection_standard_details();

    var swalWithBootstrapButtons = Swal.mixin({
        buttonsStyling: false
    });
   function get_final_inspection_standard_details() {
      
        var data = new FormData();
        data.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/getFinalInspectionStandardDetailsoffer',
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            success: function (data) {
                let resData = JSON.parse(data);
                append_final_inspection_standard_details(resData);
            },
            error: function () {
                console.log("Error");
            }
        });
    }

    function append_final_inspection_standard_details(data) {
        $('#finalInspectionStandardsDetails').html('');
        
        unsaved = false;
        var LotSize = ['2 to 8', '9 to 15', '16 to 25', '26 to 50', '51 to 90', '91 to 150', '151 to 280', '281 to 500', '501 to 1200', '1201 to 3200', '3201 to 10000', '10001 to 35000',
        '35001 to 150000', '150001 to 500000', '500001 and over'];
        var gilevels = ['-', 'I', 'II', 'III','S1', 'S2', 'S3', 'S4'];
        var SampleSizeCl = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'L', 'M', 'N', 'P', 'Q', 'R'];
        const sscL_sammplS = ['A2', 'B3', 'C5', 'D8', 'E13', 'F20', 'G32', 'H50', 'J80', 'K125', 'L200', 'M315', 'N500', 'P800', 'Q1250', 'R2000'];
        const gi = {};
        var SampleSize = [2, 3, 5, 8, 13, 20, 32, 50, 80, 125, 200, 315, 500, 800, 1250, 2000];
        var Aql = ['0.065', '0.10', '0.15', '0.25', '0.40', '0.65', '1.0', '1.5', '2.5', '4.0', '6.5'];

        const SampleSizeCl_SampleSizeGrp = {};
    var AcceptRejNo = {};
    const AcRejObj = {};
    const aqlGroup = {};
    gi[LotSize[0] + 'I'] = 'A';
    gi[LotSize[1] + 'I'] = 'A';
    gi[LotSize[2] + 'I'] = 'B';
    gi[LotSize[3] + 'I'] = 'C';
    gi[LotSize[4] + 'I'] = 'C';
    gi[LotSize[5] + 'I'] = 'D';
    gi[LotSize[6] + 'I'] = 'E';
    gi[LotSize[7] + 'I'] = 'F';
    gi[LotSize[8] + 'I'] = 'G';
    gi[LotSize[9] + 'I'] = 'H';
    gi[LotSize[10] + 'I'] = 'J';
    gi[LotSize[11] + 'I'] = 'K';
    gi[LotSize[12] + 'I'] = 'L';
    gi[LotSize[13] + 'I'] = 'M';
    gi[LotSize[14] + 'I'] = 'N';
    gi[LotSize[0] + 'II'] = 'A';
    gi[LotSize[1] + 'II'] = 'B';
    gi[LotSize[2] + 'II'] = 'C';
    gi[LotSize[3] + 'II'] = 'D';
    gi[LotSize[4] + 'II'] = 'E';
    gi[LotSize[5] + 'II'] = 'F';
    gi[LotSize[6] + 'II'] = 'G';
    gi[LotSize[7] + 'II'] = 'H';
    gi[LotSize[8] + 'II'] = 'J';
    gi[LotSize[9] + 'II'] = 'K';
    gi[LotSize[10] + 'II'] = 'L';
    gi[LotSize[11] + 'II'] = 'M';
    gi[LotSize[12] + 'II'] = 'N';
    gi[LotSize[13] + 'II'] = 'P';
    gi[LotSize[14] + 'II'] = 'Q';
    gi[LotSize[0] + 'III'] = 'B';
    gi[LotSize[1] + 'III'] = 'C';
    gi[LotSize[2] + 'III'] = 'D';
    gi[LotSize[3] + 'III'] = 'E';
    gi[LotSize[4] + 'III'] = 'F';
    gi[LotSize[5] + 'III'] = 'G';
    gi[LotSize[6] + 'III'] = 'H';
    gi[LotSize[7] + 'III'] = 'J';
    gi[LotSize[8] + 'III'] = 'K';
    gi[LotSize[9] + 'III'] = 'L';
    gi[LotSize[10] + 'III'] = 'M';
    gi[LotSize[11] + 'III'] = 'N';
    gi[LotSize[12] + 'III'] = 'P';
    gi[LotSize[13] + 'III'] = 'Q';
    gi[LotSize[14] + 'III'] = 'R';
    gi[LotSize[0] + 'S1'] = 'A';
    gi[LotSize[1] + 'S1'] = 'A';
    gi[LotSize[2] + 'S1'] = 'A';
    gi[LotSize[3] + 'S1'] = 'A';
    gi[LotSize[4] + 'S1'] = 'B';
    gi[LotSize[5] + 'S1'] = 'B';
    gi[LotSize[6] + 'S1'] = 'B';
    gi[LotSize[7] + 'S1'] = 'B';
    gi[LotSize[8] + 'S1'] = 'C';
    gi[LotSize[9] + 'S1'] = 'C';
    gi[LotSize[10] + 'S1'] = 'C';
    gi[LotSize[11] + 'S1'] = 'C';
    gi[LotSize[12] + 'S1'] = 'D';
    gi[LotSize[13] + 'S1'] = 'D';
    gi[LotSize[14] + 'S1'] = 'D';
    gi[LotSize[0] + 'S2'] = 'A';
    gi[LotSize[1] + 'S2'] = 'A';
    gi[LotSize[2] + 'S2'] = 'A';
    gi[LotSize[3] + 'S2'] = 'B';
    gi[LotSize[4] + 'S2'] = 'B';
    gi[LotSize[5] + 'S2'] = 'B';
    gi[LotSize[6] + 'S2'] = 'C';
    gi[LotSize[7] + 'S2'] = 'C';
    gi[LotSize[8] + 'S2'] = 'C';
    gi[LotSize[9] + 'S2'] = 'D';
    gi[LotSize[10] + 'S2'] = 'D';
    gi[LotSize[11] + 'S2'] = 'D';
    gi[LotSize[12] + 'S2'] = 'E';
    gi[LotSize[13] + 'S2'] = 'E';
    gi[LotSize[14] + 'S2'] = 'E';
    gi[LotSize[0] + 'S3'] = 'A';
    gi[LotSize[1] + 'S3'] = 'A';
    gi[LotSize[2] + 'S3'] = 'B';
    gi[LotSize[3] + 'S3'] = 'B';
    gi[LotSize[4] + 'S3'] = 'C';
    gi[LotSize[5] + 'S3'] = 'C';
    gi[LotSize[6] + 'S3'] = 'D';
    gi[LotSize[7] + 'S3'] = 'D';
    gi[LotSize[8] + 'S3'] = 'E';
    gi[LotSize[9] + 'S3'] = 'E';
    gi[LotSize[10] + 'S3'] = 'F';
    gi[LotSize[11] + 'S3'] = 'F';
    gi[LotSize[12] + 'S3'] = 'G';
    gi[LotSize[13] + 'S3'] = 'G';
    gi[LotSize[14] + 'S3'] = 'H';
    gi[LotSize[0] + 'S4'] = 'A';
    gi[LotSize[1] + 'S4'] = 'A';
    gi[LotSize[2] + 'S4'] = 'B';
    gi[LotSize[3] + 'S4'] = 'C';
    gi[LotSize[4] + 'S4'] = 'C';
    gi[LotSize[5] + 'S4'] = 'D';
    gi[LotSize[6] + 'S4'] = 'E';
    gi[LotSize[7] + 'S4'] = 'E';
    gi[LotSize[8] + 'S4'] = 'F';
    gi[LotSize[9] + 'S4'] = 'G';
    gi[LotSize[10] + 'S4'] = 'G';
    gi[LotSize[11] + 'S4'] = 'H';
    gi[LotSize[12] + 'S4'] = 'J';
    gi[LotSize[13] + 'S4'] = 'J';
    gi[LotSize[14] + 'S4'] = 'K';
    SampleSizeCl_SampleSizeGrp['A'] = 2;
    SampleSizeCl_SampleSizeGrp['B'] = 3;
    SampleSizeCl_SampleSizeGrp['C'] = 5;
    SampleSizeCl_SampleSizeGrp['D'] = 8;
    SampleSizeCl_SampleSizeGrp['E'] = 13;
    SampleSizeCl_SampleSizeGrp['F'] = 20;
    SampleSizeCl_SampleSizeGrp['G'] = 32;
    SampleSizeCl_SampleSizeGrp['H'] = 50;
    SampleSizeCl_SampleSizeGrp['J'] = 80;
    SampleSizeCl_SampleSizeGrp['K'] = 125;
    SampleSizeCl_SampleSizeGrp['L'] = 200;
    SampleSizeCl_SampleSizeGrp['M'] = 315;
    SampleSizeCl_SampleSizeGrp['N'] = 500;
    SampleSizeCl_SampleSizeGrp['P'] = 800;
    SampleSizeCl_SampleSizeGrp['Q'] = 1250;
    SampleSizeCl_SampleSizeGrp['R'] = 2000;

    AcRejObj['A|#|2|#|6.5'] = '0 / 1';
    AcRejObj['B|#|3|#|4.0'] = '0 / 1';
    AcRejObj['C|#|5|#|2.5'] = '0 / 1';
    AcRejObj['D|#|8|#|1.5'] = '0 / 1';
    AcRejObj['D|#|8|#|6.5'] = '1 / 2';
    AcRejObj['E|#|13|#|1.0'] = '0 / 1';
    AcRejObj['E|#|13|#|4.0'] = '1 / 2';
    AcRejObj['E|#|13|#|6.5'] = '2 / 3';
    AcRejObj['F|#|20|#|2.5'] = '1 / 2';
    AcRejObj['F|#|20|#|4.0'] = '2 / 3';
    AcRejObj['F|#|20|#|6.5'] = '3 / 4';
    AcRejObj['G|#|32|#|1.5'] = '1 / 2';
    AcRejObj['G|#|32|#|2.5'] = '2 / 3';
    AcRejObj['G|#|32|#|4.0'] = '3 / 4';
    AcRejObj['G|#|32|#|6.5'] = '5 / 6';
    AcRejObj['H|#|50|#|1.0'] = '1 / 2';
    AcRejObj['H|#|50|#|1.5'] = '2 / 3';
    AcRejObj['H|#|50|#|2.5'] = '3 / 4';
    AcRejObj['H|#|50|#|4.0'] = '5 / 6';
    AcRejObj['H|#|50|#|6.5'] = '7 / 8';
    AcRejObj['J|#|80|#|1.0'] = '2 / 3';
    AcRejObj['J|#|80|#|1.5'] = '3 / 4';
    AcRejObj['J|#|80|#|2.5'] = '5 / 6';
    AcRejObj['J|#|80|#|4.0'] = '7 / 8';
    AcRejObj['J|#|80|#|6.5'] = '10 / 11';
    AcRejObj['K|#|125|#|1.0'] = '3 / 4';
    AcRejObj['K|#|125|#|1.5'] = '5 / 6';
    AcRejObj['K|#|125|#|2.5'] = '7 / 8';
    AcRejObj['K|#|125|#|4.0'] = '10 / 11';
    AcRejObj['K|#|125|#|6.5'] = '14 / 15';
    AcRejObj['L|#|200|#|1.0'] = '5 / 6';
    AcRejObj['L|#|200|#|1.5'] = '7 / 8';
    AcRejObj['L|#|200|#|2.5'] = '10 / 11';
    AcRejObj['L|#|200|#|4.0'] = '14 / 15';
    AcRejObj['L|#|200|#|6.5'] = '21 / 22';
    AcRejObj['M|#|315|#|1.0'] = '7 / 8';
    AcRejObj['M|#|315|#|1.5'] = '10 / 11';
    AcRejObj['M|#|315|#|2.5'] = '14 / 15';
    AcRejObj['M|#|315|#|4.0'] = '21 / 22';
    AcRejObj['N|#|500|#|1.0'] = '10 / 11';
    AcRejObj['N|#|500|#|1.5'] = '14 / 15';
    AcRejObj['N|#|500|#|2.5'] = '21 / 22';
    AcRejObj['P|#|800|#|1.0'] = '14 / 15';
    AcRejObj['P|#|800|#|1.5'] = '21 / 22';
    AcRejObj['Q|#|1250|#|1.0'] = '21 / 22';
    //
    for (let a = 0; a < sscL_sammplS.length; a++) {
        for (let b = 0; b < 11; b++) {
            if (b == 10 && a == 1) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if ((b == 9 || b == 10) && a == 2) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if ((b == 9 || b == 10) && a == 2) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if ((b == 8 || b == 9 || b == 10) && a == 3) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if ((b == 7 || b == 8 || b == 9) && a == 4) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if (b == 10 && a == 4) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if ((b == 6 || b == 7 || b == 8) && a == 5) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if (b == 9 && a == 5) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if (b == 10 && a == 5) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if ((b == 5 || b == 6 || b == 7) && a == 6) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if (b == 8 && a == 6) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if (b == 9 && a == 6) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if (b == 10 && a == 6) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if ((b == 4 || b == 5 || b == 6) && a == 7) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if (b == 7 && a == 7) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if (b == 8 && a == 7) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if (b == 9 && a == 7) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if (b == 10 && a == 7) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if ((b == 3 || b == 4 || b == 5) && a == 8) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if (b == 6 && a == 8) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if (b == 7 && a == 8) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if (b == 8 && a == 8) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if (b == 9 && a == 8) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if (b == 10 && a == 8) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if ((b == 2 || b == 3 || b == 5) && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if (b == 5 && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if (b == 6 && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if (b == 7 && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if (b == 8 && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if (b == 9 && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if (b == 10 && a == 9) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 15';
            }
            else if ((b == 1 || b == 2 || b == 3) && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if(b == 4 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if(b == 5 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if(b == 6 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if(b == 7 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if(b == 8 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if(b == 9 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 15';
            }
            else if(b == 10 && a == 10) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else if((b == 0 || b == 1 || b == 2) && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if(b == 3 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if(b == 4 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if(b == 5 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if(b == 6 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if(b == 7 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if(b == 8 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 15';
            }
            else if(b == 9 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else if(b == 10 && a == 11) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else if((b == 0 || b == 1) && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if(b == 2 && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if(b == 3 && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if(b == 4 && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if(b == 5 && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if(b == 6 && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if(b == 7 && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 15';
            }
            else if((b == 8 || b == 9 || b == 10) && a == 12) {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else if(b == 0 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '1 / 2';
            }
            else if(b == 1 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if(b == 2 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if(b == 3 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if(b == 4 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if(b == 5 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if(b == 6 && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 15';
            }
            else if((b == 7 || b == 8 || b == 9 || b == 10) && a == 13) { //P
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else if(b == 0 && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '2 / 3';
            }
            else if(b == 1 && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if(b == 2 && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if(b == 3 && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if(b == 4 && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if(b == 5 && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 15';
            }
            else if((b == 6 || b == 7 || b == 8 || b == 9 || b == 10) && a == 14) { //Q
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else if(b == 0 && a == 15) { //R
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '3 / 4';
            }
            else if(b == 1 && a == 15) { //R
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '5 / 6';
            }
            else if(b == 2 && a == 15) { //R
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '7 / 8';
            }
            else if(b == 3 && a == 15) { //R
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '10 / 11';
            }
            else if(b == 4 && a == 15) { //R
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '14 / 25';
            }
            else if((b == 5 || b == 6 || b == 7 || b == 8 || b == 9 || b == 10) && a == 15) { //R
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '21 / 22';
            }
            else {
                AcceptRejNo[sscL_sammplS[a] + '||' + Aql[b]] = '0 / 1';
            }
        }
    }
    //console.log(AcceptRejNo, 'AcceptRejNo');
    AcRejObj['B|#|3|#|4.0'] = '0 / 1';
    AcRejObj['C|#|5|#|2.5'] = '0 / 1';
    AcRejObj['D|#|8|#|1.5'] = '0 / 1';
    AcRejObj['D|#|8|#|6.5'] = '1 / 2';
    AcRejObj['E|#|13|#|1.0'] = '0 / 1';
    AcRejObj['E|#|13|#|4.0'] = '1 / 2';
    AcRejObj['E|#|13|#|6.5'] = '2 / 3';
    AcRejObj['F|#|20|#|2.5'] = '1 / 2';
    AcRejObj['F|#|20|#|4.0'] = '2 / 3';
    AcRejObj['F|#|20|#|6.5'] = '3 / 4';
    AcRejObj['G|#|32|#|1.5'] = '1 / 2';
    AcRejObj['G|#|32|#|2.5'] = '2 / 3';
    AcRejObj['G|#|32|#|4.0'] = '3 / 4';
    AcRejObj['G|#|32|#|6.5'] = '5 / 6';
    AcRejObj['H|#|50|#|1.0'] = '1 / 2';
    AcRejObj['H|#|50|#|1.5'] = '2 / 3';
    AcRejObj['H|#|50|#|2.5'] = '3 / 4';
    AcRejObj['H|#|50|#|4.0'] = '5 / 6';
    AcRejObj['H|#|50|#|6.5'] = '7 / 8';
    AcRejObj['J|#|80|#|1.0'] = '2 / 3';
    AcRejObj['J|#|80|#|1.5'] = '3 / 4';
    AcRejObj['J|#|80|#|2.5'] = '5 / 6';
    AcRejObj['J|#|80|#|4.0'] = '7 / 8';
    AcRejObj['J|#|80|#|6.5'] = '10 / 11';
    AcRejObj['K|#|125|#|1.0'] = '3 / 4';
    AcRejObj['K|#|125|#|1.5'] = '5 / 6';
    AcRejObj['K|#|125|#|2.5'] = '7 / 8';
    AcRejObj['K|#|125|#|4.0'] = '10 / 11';
    AcRejObj['K|#|125|#|6.5'] = '14 / 15';
    AcRejObj['L|#|200|#|1.0'] = '5 / 6';
    AcRejObj['L|#|200|#|1.5'] = '7 / 8';
    AcRejObj['L|#|200|#|2.5'] = '10 / 11';
    AcRejObj['L|#|200|#|4.0'] = '14 / 15';
    AcRejObj['L|#|200|#|6.5'] = '21 / 22';
    AcRejObj['M|#|315|#|1.0'] = '7 / 8';
    AcRejObj['M|#|315|#|1.5'] = '10 / 11';
    AcRejObj['M|#|315|#|2.5'] = '14 / 15';
    AcRejObj['M|#|315|#|4.0'] = '21 / 22';
    AcRejObj['N|#|500|#|1.0'] = '10 / 11';
    AcRejObj['N|#|500|#|1.5'] = '14 / 15';
    AcRejObj['N|#|500|#|2.5'] = '21 / 22';
    AcRejObj['P|#|800|#|1.0'] = '14 / 15';
    AcRejObj['P|#|800|#|1.5'] = '21 / 22';
    AcRejObj['Q|#|1250|#|1.0'] = '21 / 22';

    var GlbApprovingauthority = ['Buyer', 'Buyer Agent', 'Buyer Office', 'Buyer Office Agent', 'Third Party'];


        let final_inspection_standard = {
            data: data.data,
            columns: [
                { title:'mode', width:'0%',align:'center',type:'hidden'},
                 { type: 'checkbox', title: 'Mark', width: '8%', align: 'left' },
                { title: 'P.O. No. /\n Enq. Ref. No.', width: '8%', align: 'left', readOnly: true },
                { title: 'Combo / Colour', width: '8%', align: 'left', readOnly: true },
                { title: 'P.O. / Sample\n Qty.', width: '8%', align: 'right', readOnly: true },
                { title: 'Pcs. / Set', width: '8%', align: 'center', readOnly: true },
                { title: 'Lot / Batch Size', width: '8%', align: 'center', readOnly: true },
                { title: 'General / Special\n Inspection Level', width: '13%', align: 'center', type: 'dropdown', source: gilevels },
                { title: 'Sample Size\n Code Letter', width: '8%', align: 'center', readOnly: true },
                { title: 'Sample Size', width: '6%', align: 'right', readOnly: true },
                { title: 'Critical\n AQL', width: '7%', align: 'center', type: 'dropdown', source: Aql },
                { title: 'Major\n AQL', width: '7%', align: 'center', type: 'dropdown', source: Aql },
                { title: 'Minor\n AQL', width: '7%', align: 'center', type: 'dropdown', source: Aql },
                { title: 'Inspection\n Authority', width: '8%', align: 'left', type: 'dropdown', source: GlbApprovingauthority },
                { title: 'FI Scheduled\n Date', width: '8%', align: 'center', type: 'calendar' },
                { title: 'FI Offered\n Date', width: '8%', align: 'center', type: 'calendar', readOnly: true },
                { title:'final_inspection_standard_id', width:'0%',align:'center',type:'hidden'},
                { title:'po_size_wise_id', width:'0%',align:'center',type:'hidden'},
                { title:'fi_status_re', width:'0%',align:'center',type:'hidden'},
            ],
            minDimensions: [4, 1],
            allowDeleteColumn: false,
            allowInsertRow: true,
            allowInsertColumn: false,
            onchange:function () {
                unsaved = true;
            },
            updateTable:function(instance, cell, col, row, val, label, cellName) {
                if (col == 6) {
                    lotsizeUs = val;
                }
                if (col == 7) {
                    giLevelUs = val;
                }
                if (col == 8) {
                    sampleSizeCodeLetter = gi[lotsizeUs + giLevelUs];
                    $(cell).text(sampleSizeCodeLetter);
                    instance.jexcel.options.data[row][col] = sampleSizeCodeLetter;
                }
                if(col == 9) {
                    sampleSize = SampleSizeCl_SampleSizeGrp[sampleSizeCodeLetter];
                    $(cell).text(SampleSizeCl_SampleSizeGrp[sampleSizeCodeLetter]);
                    instance.jexcel.options.data[row][col] = SampleSizeCl_SampleSizeGrp[sampleSizeCodeLetter];
                }
    //           if (col == 18 && (val == '4' || val == '5')) {
    //             console.log(val);

    //     let totalCols = instance.options.columns.length;

    //     for (let c = 0; c < totalCols; c++) {

    //         let td = instance.getCellFromCoords(c, row);
    //         if (!td) continue;

    //         // Make cell read-only
    //         td.classList.add('row-readonly');
    //         td.style.backgroundColor = '#e9ecef';

    //         // Disable checkbox if exists
    //         let checkbox = td.querySelector('input[type="checkbox"]');
    //         if (checkbox) {
    //             checkbox.disabled = true;
    //         }
    //     }
    // }

   if(col == 1) {
                //console.log(col,'col');
                fistatus=instance.jexcel.options.data[row][18];
                console.log(fistatus,'fistatus');
                if(fistatus == '4' || fistatus == '5' ){
                 $(cell).addClass('readonly');
                }
            


            }
            }
        };
    
        // var final_inspection_standard_vm = new Vue({
        //     el: '#finalInspectionStandardsDetails',
        //     mounted: function () {
        //         let spreadsheet = jexcel(this.$el, final_inspection_standard);
        //         Object.assign(this, spreadsheet);
        //     },
        //     methods: {
        //         submitData: function () {
        //             let data = this.getData();
        //             final_inspection_standard_details_vm(data);
        //         },
        //     }
        // });
    

        
    //     $('#final_inspection_standard_btn').click(function () {
    //         swalWithBootstrapButtons.fire({
    //             title: 'Are you sure want to \n save the details ?', 
    //             //text: "If you save You won't be able to revert this!", 
    //             type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
    //         }).then(function (result) {
    //             if (result.value) {
    //                 final_inspection_standard_vm.submitData();
    //                 fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
    //                 swalWithBootstrapButtons.fire({
    //                     title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
    //                 }).then(function () {
                       
    //                     if (result.isConfirmed) {
    // // Target the currently active tab in the nav-pills
    //         let $active = $('.nav-pills li.active');
    //          let $next = $active.next('li');

    //         if ($next.length) {
    //       $next.find('a[data-toggle="tab"]').tab('show'); // Activate next tab
    //      _call_to_documentation();


    //       }

    // // Scroll to the <ul> nav-pills element
    //       setTimeout(function () {
    //       $('html, body').animate({
    //         scrollTop: $('.nav-pills').offset().top - 120 // adjust for sticky headers
    //       }, 500);
    //       }, 300);

    //     }
    //                 })
    //             } else if (result.dismiss === Swal.DismissReason.cancel) {
    //                 swalWithBootstrapButtons.fire({
    //                     title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
    //                 });
    //             }
    //         });
    //     });



    $('#final_inspection_standard_btn_offer').click(function () {
            swalWithBootstrapButtons.fire({
                title: 'Are you sure want to \n save the details ?', 
                //text: "If you save You won't be able to revert this!", 
                type: 'warning', showCancelButton: true, scrollbarPadding: false, confirmButtonText: 'Yes, do it!', cancelButtonText: 'No, cancel!', reverseButtons: true, customClass: { 'confirmButton': 'btn btn-green mx-2 px-3', 'cancelButton': 'btn btn-red mx-2 px-3' }
            }).then(function (result) {
                if (result.value) {
                    final_inspection_standard_vm_of.submitData();
                    //fabric = 0, lab = 0, sample = 0, embellishment = 0, bom_art_1 = 0, bom_art_2 = 0, packing = 0, final_inspection = 0, documentation = 0, checklist = 0;
                    swalWithBootstrapButtons.fire({
                        title: 'Saved!', text: 'Operation completed successfully.', type: 'success', icon: 'success', customClass: { 'confirmButton': 'btn btn-info px-5' }
                    }).then(function () {
                       
                        
                    })
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelled', text: 'Cancelled successfully.', type: 'error', icon: 'error', customClass: { 'confirmButton': 'btn btn-secondary px-5' }
                    });
                }
            });
        });
    

var final_inspection_standard_vm_of = new Vue({
            el: '#finalInspectionStandardsDetails',
            mounted: function () {
                let spreadsheet = jexcel(this.$el, final_inspection_standard);
                Object.assign(this, spreadsheet);
            },
            methods: {
                submitData: function () {
                    let data = this.getData();
                    console.log()
                    final_inspection_standard_details_vm(data);
                },
            }
        });


        
     function final_inspection_standard_details_vm(data) {
        let dataform = new FormData();
        dataform.append('data', JSON.stringify(data));
        dataform.append('enquiry_id', enquiry_id);
        let request = $.ajax({
            type: "POST",
            url: base_path + 'WorkInProcess/updateFinalInspectionStandardd_offer',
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

    }

});