<!-- Dropdown Departemen -->
<div class="form-group">
    <label>Pilih Departemen:</label>
    <select id="departemen" class="form-control">
        <option value="">-- Pilih Departemen --</option>
        @foreach($departemens as $dept)
            <option value="{{ $dept->id }}">{{ $dept->nama_dept }}</option>
        @endforeach
    </select>
</div>

<!-- Dropdown Karyawan -->
<div class="form-group">
    <label>Pilih Karyawan:</label>
    <select id="karyawan" class="form-control">
        <option value="">-- Pilih Karyawan --</option>
    </select>
</div>

<!-- Script AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#departemen').on('change', function() {
        var deptId = $(this).val();
        if(deptId) {
            $.ajax({
                url: '/inventory/fetch-karyawan?dept_id=' + deptId,
                type: "GET",
                dataType: "json",
                success:function(data) {
                    $('#karyawan').empty();
                    $('#karyawan').append('<option value="">-- Pilih Karyawan --</option>');
                    $.each(data, function(key, value) {
                        $('#karyawan').append('<option value="'+ value.id +'">'+ value.nama +'</option>');
                    });
                }
            });
        } else {
            $('#karyawan').empty();
        }
    });
});
</script>