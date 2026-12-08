<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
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
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val();
        var filter_nama = $('#filter-nama').val();
        var filter_harga_min = $('#filter-harga-min').val();
        var filter_harga_max = $('#filter-harga-max').val();
        var queryParams = 'kode=' + encodeURIComponent(filter_kode) +
            '&nama=' + encodeURIComponent(filter_nama) +
            '&hargamin=' + encodeURIComponent(filter_harga_min) +
            '&hargamax=' + encodeURIComponent(filter_harga_max);

        $('#btn-export-pdf').attr('href', '{{url("master-items/pdf")}}?' + queryParams);
        $('#btn-export-excel').attr('href', '{{url("master-items/excel")}}?' + queryParams);
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: queryParams,
            success: function(results) {
                var data = results.data;

                $.each(data, function(index, item) {
                    var harga_jual = Math.round(item.harga_beli + item.harga_beli * item.laba / 100);
                    var kode = item.kode;
                    var fotoHtml = item.foto
                        ? `<img src="${item.foto}" alt="Foto" style="height:40px;width:40px;object-fit:cover;" class="rounded">`
                        : '<span class="text-muted">-</span>';
                    var kategoriHtml = (item.kategoris && item.kategoris.length)
                        ? item.kategoris.join(', ')
                        : '<span class="text-muted">-</span>';
                    var viewHtml = `<a href="{{url('master-items/view/')}}/${kode}" class="btn btn-primary btn-sm">View</a>`;

                    dataTableObj.row.add([
                        kode,
                        fotoHtml,
                        item.nama,
                        kategoriHtml,
                        item.jenis,
                        item.harga_beli,
                        harga_jual,
                        item.supplier,
                        viewHtml
                    ]).draw(false);
                });
                $('#loading-filter').hide();
            },
            error: function() {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data');
                $('#loading-filter').hide();
            }
        });
    }
</script>
