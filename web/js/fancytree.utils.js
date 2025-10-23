var CLIPBOARD;

function initFancytree(treeId, source, options = {}) {
    const defaultOptions = {
        titlesTabbable: true, // Add all node titles to TAB chain
        quicksearch: true, // Jump to nodes when pressing first character
        source: source,
        extensions: ["edit", "dnd5", "table", "gridnav"],
        dnd5: {
            preventVoidMoves: true,
            preventRecursion: true,
            autoExpandMS: 400,
            dragStart: function (node, data) {
                return true;
            },
            dragEnter: function (node, data) {
                if (!node.isFolder()) return ["before", "after"];
                return true;
            },
            dragDrop: function (node, data) {
                data.otherNode.moveTo(node, data.hitMode);
                node.parent.render(true, true);
                if (node.parent != data.otherNode.parent) {
                    data.otherNode.parent.render(true, true);
                }
                node.setExpanded(true);
            },
        },
        edit: {
            triggerStart: ["f2", "shift+click", "mac+enter", "dblclick"],
            adjustWidthOfs: 10,
            close: function (event, data) {
                data.node.data.name = data.node.title;
            },
        },
        table: {
            indentation: 20,
            nodeColumnIdx: 2,
            checkboxColumnIdx: 0,
        },
        gridnav: {
            autofocusInput: false,
            handleCursorKeys: true,
        },

    }

    const mergeOptions = { ...defaultOptions, ...options }

    return $(treeId)
        .fancytree(mergeOptions)
        .on("nodeCommand", onNodeCommand)
        .on("keydown", onKeyDown);
}


function getTreeData(treeId) {
    var tree = $.ui.fancytree.getTree(treeId);
    return JSON.stringify(tree.toDict(true));
}

function onKeyDown(e) {
    var cmd = null;
    switch ($.ui.fancytree.eventToString(e)) {
        // case "ctrl+shift+n":
        // case "meta+shift+n": // mac: cmd+shift+n
        //     cmd = "addChild";
        //     break;
        case "ctrl+c":
        case "meta+c": // mac
            cmd = "copy";
            break;
        case "ctrl+v":
        case "meta+v": // mac
            cmd = "paste";
            break;
        case "ctrl+x":
        case "meta+x": // mac
            cmd = "cut";
            break;
        case "alt+n":
        case "meta+n": // mac
            cmd = "addSibling";
            break;
        case "alt+b":
            cmd = "addFolder";
            break;
        case "del":
        case "meta+backspace": // mac
            cmd = "remove";
            break;
        // case "f2":  // already triggered by ext-edit pluging
        //   cmd = "rename";
        //   break;
        case "ctrl+up":
        case "ctrl+shift+up": // mac
            cmd = "moveUp";
            break;
        case "ctrl+down":
        case "ctrl+shift+down": // mac
            cmd = "moveDown";
            break;
        case "ctrl+right":
        case "ctrl+shift+right": // mac
            cmd = "indent";
            break;
        case "ctrl+left":
        case "ctrl+shift+left": // mac
            cmd = "outdent";
    }
    if (cmd) {
        $(this).trigger("nodeCommand", {
            cmd: cmd
        });
        return false;
    }
}

function onNodeCommand(event, data) {
    // Custom event handler that is triggered by keydown-handler and
    // context menu:
    var refNode,
        moveMode,
        tree = $.ui.fancytree.getTree(this),
        node = tree.getActiveNode();

    switch (data.cmd) {
        case "addChild":
        case "addSibling":
        case "indent":
        case "moveDown":
        case "moveUp":
        case "outdent":
        case "remove":
        case "rename":
            tree.applyCommand(data.cmd, node);
            break;
        case "cut":
            CLIPBOARD = {
                mode: data.cmd,
                data: node
            };
            break;
        case "copy":
            CLIPBOARD = {
                mode: data.cmd,
                data: node.toDict(true, function (dict, node) {
                    delete dict.key;
                }),
            };
            break;
        case "clear":
            CLIPBOARD = null;
            break;
        case "paste":
            if (CLIPBOARD.mode === "cut") {
                // refNode = node.getPrevSibling();
                CLIPBOARD.data.moveTo(node, "child");
                CLIPBOARD.data.setActive();
            } else if (CLIPBOARD.mode === "copy") {
                node.addChildren(
                    CLIPBOARD.data
                ).setActive();
            }
            break;
        case 'addFolder':
            console.log('addFolder');
            node.editCreateNode('after', {
                title: "",
                folder: true
            });
            break;
        default:
            alert("Unhandled command: " + data.cmd);
            return;
    }
}