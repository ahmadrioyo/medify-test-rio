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

    $('body').on('click', '.btn-delete', function(e) {
        e.preventDefault();
        var id = $(this).data('id');

        if (confirm('Yakin ingin menghapus data item ini?')) {
            window.location.href = "{{ url('master-items/delete') }}/" + id;
        }
    });

    function getData(){
        
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        var filter_harga_min = $('#filter-harga-min').val()
        var filter_harga_max = $('#filter-harga-max').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama + '&hargamin=' + filter_harga_min + '&hargamax=' + filter_harga_max + '&start_date=' + start_date + '&end_date=' + end_date,
            success: function(results) {
                var data = results.data

                $.each(data, function(index, item) {
                    var array_temp = [];
                    var harga_jual = parseInt(item.harga_beli) + (parseInt(item.harga_beli) * parseInt(item.laba) / 100);
                    harga_jual = Math.round(harga_jual);

                    var img = ' - ';
                    if (item.foto) {
                        var url = "{{ asset('storage') }}/" + item.foto;
                        img = `<img src="` + url + `" width="50" height="50" style="object-fit:cover" />`;
                    }

                    var html = `
                        <a href="{{url('master-items/view/')}}/` + item.kode + `" class="btn btn-sm btn-primary">View</a>
                        <button class="btn btn-sm btn-danger btn-delete" data-id="` + item.id + `">Del</button>
                    `;

                    array_temp.push(item.kode);
                    array_temp.push(item.nama);
                    array_temp.push(item.jenis);
                    array_temp.push(item.harga_beli);
                    array_temp.push(harga_jual);
                    array_temp.push(item.supplier);
                    array_temp.push(img);
                    array_temp.push(html);

                    dataTableObj.row.add(array_temp).draw(true);
                });
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();

                return;
            }
        })
    }
</script>