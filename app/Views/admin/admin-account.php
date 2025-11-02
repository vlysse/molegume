<?=$renderer -> render('header')?>
<div class="main-content">
    <table class="content-table">
        <div class="table-title">
            <h1>Accounts</h1>
        </div>
        <thead>
        <tr>
            <th>id</th>
            <th class="uname">name</th>
            <th>email</th>
            <th>password</th>
            <th>admin</th>
            <th>status</th>
            <th>delete</th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach ($params['accounts'] as $account) {
            if(boolval($account['admin'])){
                $admin = '<img src="/images/icons/check.svg" width="24px" height="24px" alt="yes" class="is-admin">';
            } else {
                $admin = '<img src="/images/icons/cancel.svg" width="24px" height="24px" alt="no class="is-not-admin">';
            }
        ?>
            <tr>
                <td><?=$account['user_id']?></td>
                <td class="uname"><?=$account['fname'].' '.$account['lname']?></td>
                <td><?=$account['email']?></td>
                <td><?=$account['password']?></td>
                <td class="admin"><?=$admin?></td>
                <td>
                    <button class="updt">
                        <div class="content">
                            <img src="/images/Icons/update.svg" alt="update" width="16px" height="16px">
                            <span>update</span>
                        </div>
                    </button>
                </td>
                <td>
                    <button class="del">
                        <div class="content">
                            <img src="/images/Icons/delete.svg" alt="delete" width="16px" height="16px">
                            <span>delete</span>
                        </div>
                    </button>
                </td>
            </tr>
        <?php }?>
        </tbody>
    </table>
    <dialog class="update">
        <div class="update-container">
            <form id="admin-status-form" method="POST" action="/admin/accounts/setrole">
                <h2>Change User Role</h2>

                <input type="hidden" name="user_id" value="123">

                <label for="is_admin">Admin Status:</label>
                <div class="select-container">
                    <select name="is_admin" id="is_admin">
                        <option value="0">👤 Not Admin</option>
                        <option value="1">🛡️ Admin</option>
                    </select>
                    <div class="select-icon-container">
                        <img src="/images/icons/dropdown.svg" width="32px" height="32px" alt="more">
                    </div>
                </div>
                <button type="submit"><img src="/images/icons/update.svg" width="24px" height="24px"></button>
            </form>
        </div>
    </dialog>
    <dialog class="delete">
        <div class="delete-container">
            <div class="del-icon"><img src="/images/icons/delete.svg" alt="delete" width="48px" height="48px"></div>
            <div class="message">Are you sure you want to delete <span class="user-selected">Prod Name</span></div>
            <div class="btn-group">
                <button type="button" class="no">No</button>
                <button type="button" class="yes">Yes</button>
            </div>
        </div>
    </dialog>
</div>
<script src="/js/ajx-accAdmin.js"></script>
<?=$renderer -> render('footer')?>
