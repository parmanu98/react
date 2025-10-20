<div class="no-gutter phantom-sidebar"></div>
<div class="no-gutter sidebar" id="nav-sidebar">
    <div class="collection-heading">
        <p class="heading"><?php echo $config['collection-title']; ?></p>
    </div>
    <ul class="nav navbar-nav" id="navbar-example">
        <li class="request intro">
            <a class="nav-link dropdown-item" href="#intro">
                <div class="request-name">Introduction</div>
            </a>
        </li>

        <?php if (!empty($introLinks)) : ?>
        <li class="toc">
            <ul>
                <?php foreach ($introLinks as $introLinkId => $introLinkLabel) : ?>
                <li class="request heading">
                    <a class="nav-link dropdown-item" href="#<?php echo $introLinkId; ?>">
                        <div class="request-name"><?php echo $introLinkLabel; ?></div>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (!empty($itemLinks)) : ?>
        <?php foreach ($itemLinks as $itemLinkId => $itemLink) : ?>
        <?php $itemLinkLabel = $itemLink['label']; ?>
        <?php if ($itemLink['type'] == 'request') : ?>
        <li class="request intro">
            <span class="<?php echo $itemLink['method']; ?> method"><?php echo $itemLink['method']; ?></span>
            <a class="nav-link dropdown-item" href="#<?php echo $itemLinkId; ?>">
                <div class="request-name"><?php echo $itemLinkLabel; ?></div>
            </a>
        </li>
        <?php else : ?>
        <li class="folder clearfix">
            <div class="folder-label clearfix">
                <div class="toggle-folder-collapse">
                    <div class="pm-doc-sprite pm-doc-sprite-triangle"></div>
                </div>
                <div class="pm-doc-sprite pm-doc-sprite-folder"></div>
                <div class="folder-link">
                    <a class="nav-link dropdown-item" href="#<?php echo $itemLinkId; ?>">
                        <div class="name truncate">
                            <span><?php echo $itemLinkLabel; ?></span>
                        </div>
                    </a>
                </div>
            </div>

            <?php if (!empty($requestLinks[$itemLinkId])) : ?>
            <ul class="user-opened">
                <?php foreach ($requestLinks[$itemLinkId] as $requestLinkId => $requestLink) : ?>
                <?php $requestLinkLabel = $requestLink['label']; ?>
                <li class="request">
                    <div class="request-name">
                        <span class="<?php echo $requestLink['method']; ?> method"><?php echo $requestLink['method']; ?></span>
                        <a class="nav-link dropdown-item" href="#<?php echo $requestLinkId; ?>">
                            <span><?php echo $requestLinkLabel; ?></span>
                        </a>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </li>
        <?php endif; ?>
        <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>
