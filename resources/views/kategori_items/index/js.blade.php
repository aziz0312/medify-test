<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table-kategori').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData();
    });

    $('.btn-get-data').click(function() {
        getData();
    });

    function getData() {
        $('#loading-filter').show();
        var dataTableObj = $('#table-kategori').DataTable();
        var filter_kode = $('#filter-kode').val();
        var filter_nama = $('#filter-nama').val();
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("kategori-items/search")}}',
            dataType: 'json',
            data: 'kode=' + encodeURIComponent(filter_kode) + '&nama=' + encodeURIComponent(filter_nama),
            success: function(results) {
                $.each(results.data, function(index, item) {
                    var viewHtml = `<a href="{{url('kategori-items/view/')}}/${item.kode}" class="btn btn-primary btn-sm">View</a>`;
                    dataTableObj.row.add([
                        item.kode,
                        item.nama,
                        item.master_items_count ?? 0,
                        viewHtml
                    ]).draw(false);
                });
                $('#loading-filter').hide();
            },
            error: function() {
                alert('Terjadi kesalahan server, tidak dapat mengambil data');
                $('#loading-filter').hide();
            }
        });
    }
</script>
