<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

function getData(){
    $('#loading-filter').show();
    var dataTableObj = $('#table').DataTable();
    var filter_kode = $('#filter-kode').val();
    var filter_nama = $('#filter-nama').val();
    var filter_harga_min = $('#filter-harga-min').val();
    var filter_harga_max = $('#filter-harga-max').val();

    dataTableObj.clear().draw();

    $.ajax({
        url: '{{url("master-items/search")}}',
        dataType: 'json',
        method: 'GET',
        data: {
            kode: filter_kode,
            nama: filter_nama,
            hargamin: filter_harga_min,
            hargamax: filter_harga_max
        },
        success: function(results) {
            if(results.status == 200) {
                var data = results.data;
                $.each(data, function(index, item) {
                    var harga_jual = Math.round(item.harga_beli + (item.harga_beli * item.laba / 100));
                    var fotoUrl = item.foto ? '/uploads/items/' + item.foto : 'https://via.placeholder.com/50';
                    var imgHtml = item.foto ? `<img src="data:image/png;base64,${item.foto}" width="50">` : 'No Image';
                    var viewBtn = `<a href="{{url('master-items/view/')}}/${item.kode}" class="btn btn-sm btn-primary">View</a>`;
                    var rowData = [
                        item.kode,
                        item.nama,
                        item.jenis,
                        item.harga_beli,
                        harga_jual,
                        imgHtml,
                        item.supplier,
                        viewBtn
                    ];
                    dataTableObj.row.add(rowData);
                });
                dataTableObj.draw(false);
            }
            $('#loading-filter').hide();
        },
        error: function(xhr) {
            $('#loading-filter').hide();
        }
    });
}
</script>