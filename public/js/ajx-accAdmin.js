$(document).ready(function (){
    const updtAdmin = document.querySelector('dialog.update');
    const deleteAcc = document.querySelector('dialog.delete');

    function fillAndOpen(name, value) {
        $('#admin-status-form h2').html(name + "\'s role");
        $('#is_admin option').each( function () {
            if($(this).val() == value) {
                $(this).prop('selected','selected')
            }
            $('dialog.update').hide();
            updtAdmin.showModal();
            $('dialog.update').fadeIn(500);
        })
    }

    function openDel(name) {
        $('.user-selected').html(name + "\'s account?");
        $('dialog.delete').hide();
        deleteAcc.showModal();
        $('dialog.delete').fadeIn(500);
    }

    $('button.updt').on('click', function () {
        userId = $(this).closest('tr').find('td:first-of-type').text();
        $.get({
            url: '/admin/accounts/one',
            data: {
                id : userId
            },
            dataType: 'json',
            success: function (response) {
                let name = response.fname + ' ' + response.lname
                fillAndOpen(name, response.admin);
            },
            error: function (){
                console.log('error occured');
            }
        })
    })

    $('button.del').on('click', function () {
        userId = $(this).closest('tr').find('td:first-of-type').text();
        $.get({
            url: '/admin/accounts/one',
            data: {
                id : userId
            },
            dataType: 'json',
            success: function (response) {
                let name = response.fname + ' ' + response.lname
                openDel(name);
            },
            error: function (){
                console.log('error occured');
            }
        })
    })

    updtAdmin.addEventListener('click', function (e){
        if(e.target == updtAdmin) {
            $('dialog.update').fadeOut(500);
            setTimeout(function () {
                updtAdmin.close();
            },500)
        };
    })

    deleteAcc.addEventListener('click', function (e){
        if(e.target == deleteAcc) {
            $('dialog.delete').fadeOut(500);
            setTimeout(function () {
                deleteAcc.close();
            },500)
        };
    })

    $('#admin-status-form').on('submit', function (e){
        e.preventDefault();
        console.log('stopped');
        $(this).append('<input type="hidden" name="id" id="id" value="'+userId+'">');
        $(this).off('submit').submit();
    })

    $(document).on('click','button.yes' ,function () {
            let form = $('<form>', {
                method: 'POST',
                action: '/admin/accounts/delete',
                style: 'display:none'
            }).append($('<input>', {
                    type: 'hidden',
                    name: 'id',
                    value: userId,
                })
            );
            $('body').append(form);
            form.submit();
        }
    );

    $(document).on('click', 'button.no', function () {
        $('dialog.delete').fadeOut(500);
        setTimeout(function () {
            deleteAcc.close();
        },500)
    });
})