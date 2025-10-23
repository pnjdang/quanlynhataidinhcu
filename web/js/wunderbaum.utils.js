function createWunderbaumTree(treeId, options = {}) {
    const defaultOptions = {
        rowHeightPx: 36,
        dnd: {
            dragStart: (e) => {
                e.event.dataTransfer.effectAllowed = "all";
                return true;
            },
            dragEnter: (e) => {
                return ["before", "after", "appendChild"];
            },
            drop: (e) => {
                e.sourceNode.moveTo(e.node, e.suggestedDropMode);
            },
        },
        edit: {
            trigger: ["clickActive", "F2", "macEnter"],
            select: true,
        },
        render(e) {
            const node = e.node;

            let columns = Object.values(e.renderColInfosById)
            if (!node.children) {
                columns = columns.filter(col => col.id);
            }

            for (const col of columns) {
                col.elem.textContent = node.data[col.id];
            }
        },
    }

    const mergeOptions = { ...defaultOptions, ...options }

    return new mar10.Wunderbaum({
        element: document.getElementById(treeId),
        ...mergeOptions
    })
}

function addTreeNode(tree, nodeData, edit = true) {
    let node;
    if (tree.activeNode) {
        const mode = tree.activeNode.children ? 'appendChild' : 'after'
        node = tree.activeNode.addNode(nodeData, mode);
    } else {
        node = tree.addChildren(nodeData);
    }
    node.setActive(true)

    if (edit) {
        setTimeout(() => node.startEditTitle(), 100)
    }
}

function convertSource(source) {
    let { data, key, folder, children, ...properties } = source
    delete data?.name
    if (children) {
        properties.children = children.map(convertSource)
        properties.type = 'folder'
    }
    return { ...properties, ...data }
}

function getTreeData(tree) {
    let treeData = tree.toDictArray()
    return treeData.map(getNodeData)
}

function getNodeData({ title, expanded, selected, data, children }) {
    for (const key in data) {
        if (key.startsWith('_')) {
            delete data[key]
        }
    }

    if (children) {
        const childrenData = children.map(getNodeData)
        return { title, expanded, selected, ...data, children: childrenData }
    }

    return { title, expanded, selected, ...data }
}