</main>
</div>
</div>


<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="<?= asset('public/admin-panel/js/bootstrap.min.js')?>"></script>
<script src="<?= asset('public/admin-panel/js/mdb.min.js')?>"></script>
<script src="<?= asset('public/ckeditor/ckeditor.js')?>"></script>
<script src="<?= asset('public/jalalidatepicker/persian-date.min.js')?>"></script>
<script src="<?= asset('public/jalalidatepicker/persian-datepicker.min.js')?>"></script>

<script>
    $(document).ready(function () {

        // CKEditor فقط وقتی اون textarea تو صفحه هست
        if ($('#summary').length) CKEDITOR.replace('summary');
        if ($('#body').length) CKEDITOR.replace('body');

        // date picker فقط وقتی فیلدش تو صفحه هست
        if ($('#published_at_view').length) {
            $("#published_at_view").persianDatepicker({
                format: 'YYYY-MM-DD HH:mm:ss',
                initialValue: false,          // مقدار فیلد رو با تاریخ الان عوض نکن
                timePicker: {
                    enabled: true,            // بدون این، ساعت قابل انتخاب نیست
                    second: { enabled: true }
                },
                toolbox: {
                    calendarSwitch: {
                        enabled: true
                    }
                },
                observer: true,
                onSelect: function (unix) {
                    $("#published_at").val(Math.floor(unix / 1000));
                }
            });
        }
    });
</script>

</body>

</html>