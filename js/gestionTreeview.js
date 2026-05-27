/* gestion du treeview */
$('#tree')
        .on('ready.jstree', function () {

            $('#tree').on('changed.jstree', function (e, data) {
                var i, j, r = [];
                for (i = 0, j = data.selected.length; i < j; i++) {
                    r.push(data.instance.get_node(data.selected[i]).a_attr.href);
                }
                //alert(r[0]);
                if ('vues/v_genererpdf.php' === r[0].substring(0, 21)) {
                    ouvrirPopup(r[0]);
                } else {
                    location.href = r[0];
                }
            });
        })

        .jstree();


