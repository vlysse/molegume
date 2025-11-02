<?=$renderer -> render('header')?>
<div class="main-content">
    <table class="content-table">
        <div class="table-menu">
            <h1>Products</h1>
            <button>
                <div class="content">
                    <img src="/images/Icons/add.svg" alt="add" width="24px" height="24px">
                    <span>Add products</span>
                </div>
            </button>
        </div>
        <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>type</th>
            <th>unit</th>
            <th>price</th>
            <th>quantity</th>
            <th>update</th>
            <th>delete</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $i = 0;
        foreach ($params['products'] as $product) :?>
        <tr>
            <td><?=$i=$i+1?></td>
            <td><?=$product->getName()?></td>
            <td><?=$product->getProdType()?></td>
            <td><?=$product->getUnit()?></td>
            <td><?=$product->getPrice()?></td>
            <td><?=$product->getQuantity()?></td>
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
        <?php endforeach;?>
        </tbody>
    </table>
    <dialog class="add">
        <div class="add-container">
            <div class="addHeader">
                <h2>Add Product</h2>
                <img src="/images/Icons/close.svg" height="24px" width="24px" class="closeAdd">
            </div>
            <form class="product-form" method="POST" action="/admin/products/create" enctype="multipart/form-data">
                <div class="same-popup">
                    <div class="same-container" style="display: none">
                        <img src="/images/icons/cancel.svg" alt="not" width="20px" height="20px"/>
                        <p class="alert-message">Message</p>
                    </div>
                </div>
                <div class="form-group">
                    <label for="prodName">Product Name:</label>
                    <input type="text" name="prodName" id="prodName" required>
                </div>
                <div class="add-edit-error" id="name-error" style="display: none"></div>

                <div class="select-wrapper">
                    <label for="prodType">Product Type:</label>
                    <select name="prodType" id="prodType" >
                        <option value="">--Select Type--</option>
                        <option value="Bredes">Bredes</option>
                        <option value="Herbs">Fines herbs</option>
                        <option value="Fruits">Fruits</option>
                        <option value="Vegetables">Vegetables</option>
                    </select>
                </div>
                <div class="add-edit-error" id="type-error" style="display: none"></div>

                <div class="select-wrapper">
                    <label for="prodUnit">Unit:</label>
                    <select name="prodUnit" id="prodUnit" >
                        <option value="">--Select Unit--</option>
                        <option value="PC">PC</option>
                        <option value="LB">LB</option>
                        <option value="PK">PK</option>
                    </select>
                </div>
                <div class="add-edit-error" id="unit-error" style="display: none"></div>

                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="text" name="quantity" id="quantity" required>
                </div>
                <div class="add-edit-error" id="qt-error" style="display: none"></div>

                <div class="form-group">
                    <label for="price">Price (Rs):</label>
                    <input type="text" name="price" id="price" required>
                </div>
                <div class="add-edit-error" id="price-error" style="display: none"></div>

                <div class="form-group" id="img-group">
                    <label for="image">Product Image:</label>
                    <input type="file" name="image" id="image" accept="image/*" style="display: none">
                    <div class="custom-btn">
                        <button id="img-custom" type="button">
                            <img src="/images/icons/upload.svg" height="20px" width="20px">
                            <span>Upload Image</span>
                        </button>
                        <span id="filename">No file choosen, yet.</span>
                    </div>
                </div>
                <div class="add-edit-error" id="img-error" style="display: none"></div>

                <div class="form-group">
                    <input type="submit" value="Add Product" class="submit-btn">
                </div>
            </form>
        </div>
    </dialog>
    <dialog class="delete" >
        <div class="delete-container">
            <div class="del-icon"><img src="/images/icons/delete.svg" alt="delete" width="48px" height="48px"></div>
            <div class="message">Are you sure you want to delete <span class="prod-selected">Prod Name</span></div>
            <div class="btn-group">
                <button type="button" class="no">No</button>
                <button type="button" class="yes">Yes</button>
            </div>
        </div>
    </dialog>
</div>
    <script src="/js/ajx-prodAdmin.js"></script>
<?=$renderer -> render('footer')?>