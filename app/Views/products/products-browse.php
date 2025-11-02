<?=$renderer -> render('header')?>

<?php
if(parse_url($_SERVER['REQUEST_URI'],PHP_URL_QUERY)){
    parse_str(parse_url($_SERVER['REQUEST_URI'],PHP_URL_QUERY),$querries);
    if(isset($querries['sort_by'])){
        $sort_mode = $querries['sort_by'];
    }
}

?>
<nav class="route">
    <a href="/">Home</a>
    <span>&gt;</span>
    <span><?=$params['prodtype']?></span>
</nav>
<div class="row">
    <aside class="links-aside">
        <h3 class="aside-title">Our Selection</h3>
        <ul class="links-aside-list">
            <li><a href="/products/vegetables" class="<?php echo(($params['prodtype']=='Vegetables')?'on-route':'')?>">Vegetables</a></li>
            <li><a href="/products/fruits" class="<?php echo(($params['prodtype']=='Fruits')?'on-route':'')?>">Fruits</a></li>
            <li><a href="/products/herbs" class="<?php echo(($params['prodtype']=='Herbs')?'on-route':'')?>">Fines herbs</a></li>
            <li><a href="/products/bredes" class="<?php echo(($params['prodtype']=='Bredes')?'on-route':'')?>">Bredes & Salad</a></li>
        </ul>
    </aside>
    <div class="prod-wrapper">
        <div class="filter">
            <div class="filter-view">
                <button id="grid-view" class="selected"><img src="/images/Icons/grid.svg" alt="list-img"></button>
                <button id="list-view" class="unselected"><img src="/images/Icons/list.svg" alt="list-img"></button>
            </div>
            <div class="filter-sort">
                <form method="GET" action="<?=parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)?>"id="filter">
                    <select id="filter-sort" name="sort_by">
                        <option value="default" <?=(isset($sort_mode) and $sort_mode ==='default')?'selected':''?>>Default Sorting</option>
                        <option value="A-Z" <?=(isset($sort_mode) and $sort_mode==='A-Z')?'selected':''?>>Alphabetically, A-Z</option>
                        <option value="Z-A" <?=(isset($sort_mode) and $sort_mode==='Z-A')?'selected':''?>>Alphabetically, Z-A</option>
                        <option value="low-high" <?=(isset($sort_mode) and $sort_mode==='low-high')?'selected':''?>>Price, low-high</option>
                        <option value="high-low" <?=(isset($sort_mode) and $sort_mode==='high-low')?'selected':''?>>Price, high-low</option>
                        <option value="new-old" <?=(isset($sort_mode) and $sort_mode==='new-old')?'selected':''?>>Date, new-old</option>
                        <option value="old-new" <?=(isset($sort_mode) and $sort_mode==='old-new')?'selected':''?>>Date, old-new</option>
                    </select>
                    <div class="select-icon"><img src="/images/Icons/dropdown.svg"></div>
                </form>
            </div>
        </div>
        <div class="prod-list">
            <?php if(!empty($params['products'])):?>
                <?php foreach($params['products'] as $product):?>
                    <div class="prod-box">
                        <img src="<?=$product->getImageDirectory()?>" width="100" height="100" alt="<?=$product->getName()?>">
                        <a href="/products/<?=strtolower($params['prodtype'])?>" class="prod-type"><?=substr($params['prodtype'],0,strlen($params['prodtype'])-1)?></a>
                        <a href="" class="prod-name"><?=$product->getName()?></a>
                        <div class="info">
                            <p class="price"><?=number_format($product->getPrice(),2)?><span class="unit"> / <?=$product->getUnit()?></span></p>
                        </div>
                        <?php if($product->getQuantity() == 0):?>
                            <button class="navailable">Not Available</button>
                        <?php else:?>
                            <button class="add-to-cart">Add to cart</button>
                        <?php endif;?>
                    </div>
                <?php endforeach;?>
            <?php else:?>
                <h2 id="empty">No product in this section, coming soon</h2>
            <?php endif;?>
        </div>
        <div class="pagination">
            <div class="pagination-links">
                <?php
                if(!(empty($params['products']))) {
                    $params['paginator']->createLinks(3,'pagination-links-ul');
                }
                ?>
            </div>
            <div class="pagination-results">
                <span class="interval">SHOWING <?=$params['paginator']->_row_start+1?>-<?=$params['paginator']->_row_end?></span>
                <span class="total-result"> OF <?=$params['paginator']->_total?> RESULTS</span>
            </div>
        </div>
    </div>
</div>
<?=$renderer -> render('footer')?>
