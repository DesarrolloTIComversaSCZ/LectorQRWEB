import { Column } from "../Classes/Column.js";
export class MutableEntity {
    constructor(entity = {}) {
        this.container = "";
        this.data = [];
        this.filteredData = [];
        this.headers = [];
        this.messageIsEmpty = "No se encontraron registros que cumplan con la configuración solicitada";
        this.options = new Options();
        this.buttonsAux = [];
        try {
            if (typeof entity !== "object" || entity === null || Object.keys(entity).length === 0) {
                return;
            }
            this.setContainer(entity);
            this.setData(entity);
            this.setMessageIsEmpty(entity);
            this.setOptions(entity);
            this.setButtons(entity);
            this.headers = this.getHeaders();
            this.setFilteredData();
            this.setSelectableAll();
            this.setButtonsAux(entity);
        }
        catch (e) {
            if (e instanceof Error) {
                console.error(e.message);
            }
            throw new Error("Error in format, check 'options'");
        }
    }
    setContainer(entity = {}) {
        if (!("container" in entity) || typeof entity.container != "string") {
            throw new Error(`Error: The 'container' property is required and must be a string. Received value: ${entity.container}`);
        }
        this.container = entity.container;
    }
    setData(entity = {}) {
        if (!entity.data || !Array.isArray(entity.data)) {
            throw new Error("ERROR: The 'data' property is required or is not a valid array.");
        }
        if (!Array.isArray(entity.data)) {
            throw new Error("ERROR: The 'data' property must be a valid array.");
        }
        if (!this.checkDataStructure(entity.data)) {
            throw new Error("ERROR: All objects in the Mutable table must have the same structure.");
        }
        this.data = entity.data;
        this.data = this.data.map((item, index) => ({
            ...item,
            mutable_index: index,
        }));
    }
    setFilteredData() {
        this.filteredData = this.data.map((item, index) => ({
            ...item,
            mutable_index: index,
        }));
    }
    setMessageIsEmpty(entity) {
        var _a;
        if ("messageIsEmpty" in entity && typeof entity.messageIsEmpty !== "string") {
            throw new Error(`Error: The 'messageIsEmpty' property is required and must be a string. Received value: ${entity.messageIsEmpty}`);
        }
        this.messageIsEmpty = (_a = entity.messageIsEmpty) !== null && _a !== void 0 ? _a : this.messageIsEmpty;
    }
    setOptions(entity) {
        if (typeof entity !== "object" || entity === null || Object.keys(entity).length === 0) {
            return;
        }
        this.options = new Options(entity.options);
    }
    setButtons(entity) {
        if ("buttons" in entity && !(typeof entity.buttons == "function")) {
            throw new Error("If buttons is included this must be a function");
        }
        else {
            if (entity.buttons) {
                const isValidFunction = this.isValidRenderFunction(entity.buttons);
                if (!isValidFunction) {
                    throw new Error("The render function must accept a string as a parameter and return a string.");
                }
            }
        }
        this.buttons =
            "buttons" in entity
                ? entity.buttons
                : function () {
                    return "";
                };
    }
    setSelectableAll() {
        if (this.options.selectableAll) {
            this.data = this.data.map((item) => ({
                ...item,
                selectable: false,
            }));
        }
    }
    setButtonsAux(entity) {
        if ("options" in entity) {
            if (Array.isArray(entity.buttonsAux)) {
                this.buttonsAux = [];
                entity.buttonsAux.forEach((item) => {
                    try {
                        const buttonAuxInstance = new ButtonAux(item);
                        this.buttonsAux.push(buttonAuxInstance);
                    }
                    catch (error) { }
                });
            }
        }
    }
    //METHODS
    getHeaders(data = this.data[0]) {
        return Object.keys(data);
    }
    checkDataStructure(data) {
        if (!Array.isArray(data) || data.length === 0) {
            throw new Error("ERROR: The 'data' attribute contains no records.");
        }
        const keysReference = Object.keys(data[0]);
        const keysSet = new Set(keysReference);
        return data.every((item) => {
            const keysItem = Object.keys(item);
            return keysReference.length === keysItem.length && keysItem.every((key) => keysSet.has(key));
        });
    }
    removeColumns(removeColumns) {
        try {
            if (removeColumns.length > 0) {
                const columnsToRemove = new Set(removeColumns);
                this.data = this.data.map((record) => {
                    return Object.fromEntries(Object.entries(record).filter(([key]) => !columnsToRemove.has(key)));
                });
            }
        }
        catch (e) {
            if (e instanceof Error) {
                console.error(`An error ocurred: ${e.message}`);
                throw `An error ocurred: ${e.message}`;
            }
        }
    }
    isValidRenderFunction(func) {
        try {
            const result = func("test");
            if (typeof result !== "string") {
                return false;
            }
            return true;
        }
        catch (e) {
            return false;
        }
    }
}
export class Options {
    constructor(Options = {}) {
        this.scrollable = true;
        this.sortableAll = true;
        this.searchableAll = true;
        this.filterableAll = false;
        this.selectableAll = false;
        this.hideColumns = [];
        this.removeColumns = [];
        this.columns = [];
        this.orderBy = new OrderBy();
        this.paginator = new Paginator();
        this.exportable = new Exportable();
        if (typeof Options != "object" || Options === null || Object.keys(Options).length === 0) {
            return;
        }
        this.setScrollable(Options);
        this.setSortableAll(Options);
        this.setSearchableAll(Options);
        this.setFilterableAll(Options);
        this.setSelectableAll(Options);
        this.setHideColumns(Options);
        this.setRemoveColumns(Options);
        this.setColumns(Options);
        this.setOrderBy(Options);
    }
    setScrollable(Options = {}) {
        this.scrollable = typeof Options.scrollable === "boolean" ? Options.scrollable : true;
    }
    setSortableAll(Options = {}) {
        this.sortableAll = typeof Options.sortableAll === "boolean" ? Options.sortableAll : true;
    }
    setSearchableAll(Options = {}) {
        this.searchableAll = typeof Options.searchableAll === "boolean" ? Options.searchableAll : true;
    }
    setFilterableAll(Options = {}) {
        this.filterableAll = typeof Options.filterableAll === "boolean" ? Options.filterableAll : false;
    }
    setSelectableAll(Options = {}) {
        this.selectableAll = typeof Options.selectableAll === "boolean" ? Options.selectableAll : false;
    }
    setHideColumns(Options = {}) {
        if ("hideColumns" in Options) {
            if (!Array.isArray(Options.hideColumns) || Options.hideColumns.some((item) => typeof item !== "string")) {
                throw new Error(`"The 'hideColumns' must be an array with all its properties of type string"`);
            }
            this.hideColumns = Options.hideColumns;
        }
    }
    setRemoveColumns(Options = {}) {
        if ("removeColumns" in Options) {
            if (!Array.isArray(Options.removeColumns) || Options.removeColumns.some((item) => typeof item !== "string")) {
                throw new Error(`"The 'removeColumns' must be an array with all its properties of type string"`);
            }
            this.removeColumns = Options.removeColumns;
        }
    }
    setColumns(Options = {}) {
        if ("columns" in Options) {
            if (!Array.isArray(Options.columns) || Options.columns.some((item) => typeof item !== "object")) {
                throw new Error("The 'columns' in 'options' must be an array .");
            }
            else {
                let pivoteColumn = new Column();
                Options.columns.forEach((item) => {
                    var _a;
                    let isOk = pivoteColumn.toEvaluation(item);
                    if (isOk) {
                        this.columns = [...((_a = this.columns) !== null && _a !== void 0 ? _a : []), new Column(item)];
                    }
                });
            }
        }
    }
    setOrderBy(Options = {}) {
        if ("orderBy" in Options) {
            if (typeof Options === "object" && Options !== null && Object.keys(Options).length > 0) {
                this.orderBy = new OrderBy(Options.orderBy);
            }
        }
        else {
            this.orderBy = new OrderBy();
        }
    }
    setPaginator(Options = {}) {
        if (typeof Options === "object" && Options !== null && Object.keys(Options).length > 0) {
            if ("paginator" in Options) {
                this.paginator = new Paginator(Options.paginator);
            }
        }
    }
    setExportable(Options = {}) {
        if (typeof Options === "object" && Options !== null && Object.keys(Options).length > 0) {
            if ("exportable" in Options) {
                this.exportable = new Exportable(Options.exportable);
            }
        }
    }
}
export class OrderBy {
    constructor(orderBy = {}) {
        this.column = "";
        this.order = "ASC";
        if (typeof orderBy !== "object" || orderBy === null || Object.keys(orderBy).length === 0) {
            return;
        }
        this.setColumn(orderBy);
        this.setOrder(orderBy);
    }
    setColumn(orderBy = {}) {
        if (typeof orderBy.column !== "string" || orderBy.column.trim() === "") {
            throw new Error("The 'column' property is required and must be a non-empty string.");
        }
        this.column = orderBy.column;
    }
    setOrder(orderBy = {}) {
        if (typeof orderBy.order === "string" && ["ASC", "DESC"].includes(orderBy.order)) {
            this.order = orderBy.order;
        }
    }
}
export class Paginator {
    constructor(paginator = {}) {
        this.enabled = true;
        this.recordsPerPage = 10;
        this.optionsRecordsPerPage = [10, 20, 50, 100, 200];
        this.page = 1;
        if (typeof paginator !== "object" || paginator === null || Object.keys(paginator).length === 0) {
            return;
        }
        this.setEnabled(paginator);
        this.setRecordsPerPage(paginator);
        this.setOptionsRecordsPerPage(paginator);
        this.setPage(paginator);
    }
    setEnabled(paginator = {}) {
        var _a;
        if ("enabled" in paginator && typeof paginator.enabled !== "boolean") {
            throw new Error("The 'enabled' property must be a boolean.");
        }
        this.enabled = (_a = paginator.enabled) !== null && _a !== void 0 ? _a : this.enabled;
    }
    setRecordsPerPage(paginator = {}) {
        var _a;
        if ("recordsPerPage" in paginator && (typeof paginator.recordsPerPage !== "number" || paginator.recordsPerPage <= 0)) {
            throw new Error("The 'recordsPerPage' property must be a positive number.");
        }
        this.recordsPerPage = (_a = paginator.recordsPerPage) !== null && _a !== void 0 ? _a : this.recordsPerPage;
    }
    setOptionsRecordsPerPage(paginator = {}) {
        var _a;
        if ("optionsRecordsPerPage" in paginator && (!Array.isArray(paginator.optionsRecordsPerPage) || paginator.optionsRecordsPerPage.some((item) => typeof item !== "number"))) {
            throw new Error("The 'optionsRecordsPerPage' property must be an array of numbers.");
        }
        this.optionsRecordsPerPage = (_a = paginator.optionsRecordsPerPage) !== null && _a !== void 0 ? _a : this.optionsRecordsPerPage;
    }
    setPage(paginator = {}) {
        var _a;
        if ("page" in paginator && (typeof paginator.page !== "number" || paginator.page <= 0)) {
            throw new Error("The 'page' property must be a positive number.");
        }
        this.page = (_a = paginator.page) !== null && _a !== void 0 ? _a : this.page;
    }
}
export class Exportable {
    constructor(exportable = {}) {
        this.active = false;
        this.formats = ["csv", "excel", "pdf", "json"];
        this.saveName = "";
        this.title = "";
        this.delimiter = "";
        this.timestamp = false;
        if (typeof exportable !== "object" || exportable === null || Object.keys(exportable).length === 0) {
            return;
        }
        this.setActive(exportable);
        this.setFormats(exportable);
        this.setSaveName(exportable);
        this.setTitle(exportable);
        this.setDelimiter(exportable);
        this.setTimestamp(exportable);
    }
    setActive(exportable = {}) {
        if (typeof exportable.active !== "boolean") {
            throw new Error('The "active" property must be of type boolean.');
        }
        this.active = exportable.active;
    }
    setFormats(exportable = {}) {
        const validFormats = ["csv", "excel", "pdf", "json"];
        if (exportable.formats) {
            const invalidFormats = exportable.formats.filter((format) => !validFormats.includes(format));
            if (invalidFormats.length > 0) {
                console.warn(`Some of the provided formats are invalid: ${invalidFormats.join(", ")}. These will be ignored.`);
            }
            this.formats = exportable.formats.filter((format) => validFormats.includes(format));
            if (this.formats.length === 0) {
                throw new Error("No valid formats were provided.");
            }
        }
    }
    setSaveName(exportable = {}) {
        if (typeof exportable.saveName !== "string") {
            throw new Error('The "saveName" property must be of type string.');
        }
        if (exportable.saveName.length > 100) {
            console.warn("The value of saveName exceeds 100 characters. It will be truncated to 50 characters.");
            this.saveName = exportable.saveName.slice(0, 50);
        }
        else {
            this.saveName = exportable.saveName;
        }
    }
    setTitle(exportable = {}) {
        if (typeof exportable.title !== "string") {
            throw new Error('The "title" property must be of type string.');
        }
        if (exportable.title.length > 50) {
            console.warn("The value of title exceeds 50 characters. It will be truncated to 50 characters.");
            this.title = exportable.title.slice(0, 50);
        }
        else {
            this.title = exportable.title;
        }
    }
    setDelimiter(exportable = {}) {
        if (typeof exportable.delimiter !== "string") {
            this.delimiter = ",";
        }
        else if (exportable.delimiter.length > 3) {
            throw new Error("The value of delimiter cannot exceed 3 characters.");
        }
        else {
            this.delimiter = exportable.delimiter;
        }
    }
    setTimestamp(exportable = {}) {
        if (typeof exportable.timestamp !== "boolean") {
            throw new Error('The "timestamp" property must be of type boolean.');
        }
        this.timestamp = exportable.timestamp;
    }
    ExportLikeExcel(data) {
        console.log("Exportando como Excel:", data);
        // ExcelFileGenerator.export(data as any[], "DatosExportados.xlsx");
    }
    ExportLikeCSV(data) {
        console.log("Exporting like CSV", data);
    }
    ExportLikePDF(data) { }
    ExportLikeJSON(data) {
        console.log("Exporting like JSON", data);
    }
}
export class ButtonAux {
    constructor(entity = {}) {
        this.content = "";
        this.classes = "";
        this.toltip = "";
        if (typeof entity !== "object" || entity === null) {
            throw new Error("The input entity must be an object.");
        }
        this.setContent(entity);
        this.setClasses(entity);
        this.setTooltip(entity);
        this.setAction(entity);
    }
    setContent(entity = {}) {
        var _a;
        if ("content" in entity && typeof entity.content !== "string") {
            throw new Error("Content is required and must be a string");
        }
        this.content = (_a = entity.content) !== null && _a !== void 0 ? _a : "Click me!";
    }
    setClasses(entity = {}) {
        var _a;
        if ("classes" in entity && typeof entity.classes !== "string") {
            throw new Error("Classes must be a string");
        }
        this.classes = (_a = entity.classes) !== null && _a !== void 0 ? _a : "";
    }
    setTooltip(entity = {}) {
        var _a;
        if ("toltip" in entity && typeof entity.toltip !== "string") {
            throw new Error("Tooltip must be a string");
        }
        this.toltip = (_a = entity.toltip) !== null && _a !== void 0 ? _a : "";
    }
    setAction(entity = {}) {
        if ("action" in entity && typeof entity.action !== "function") {
            throw new Error("Action must be a function");
        }
        this.action = entity.action;
    }
}
