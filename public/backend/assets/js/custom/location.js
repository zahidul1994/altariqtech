$(document).ready(function () {

$('#division_id').change(function(){
    $('#district_id').html(null);
    $('#thana_id').html(null);
var divisionId = $(this).val();
if (divisionId) {
    $.ajax({
        type: "GET",
        url: url + '/get-district/' + divisionId,
        dataType: "JSON",
        success: function(data) {
            if (data) {
                $('#district_id').html('<option value="" selected>Select District</option>');
                $.each(data, function(key, value) {
                    $('#district_id').append('<option value="' + value.id + '">' + value.district + '</option>');
                });
            }
        }
    });
}
    
});

$('#district_id').change(function(){
   $('#thana_id').html(null);
var districtId = $(this).val();
if (districtId) {
    $.ajax({
        type: "GET",
        url: url + '/get-thana/' + districtId,
        dataType: "JSON",
        success: function(data) {
            if (data) {
                $('#thana_id').html('<option value="" selected>Select Thana</option>');
                $.each(data, function(key, value) {
                    $('#thana_id').append('<option value="' + value.id + '">' + value.thana + '</option>');
                });
            }
        }
    });
}
    
});







   });