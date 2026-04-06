import { Column } from "../Classes/Column.js";

export class MutableEntity {
  public container: string = "";
  public data: Record<string, any>[] = [];
  public filteredData: Record<string, any>[] = [];
  public headers: string[] = [];
  public messageIsEmpty?: string = "No se encontraron registros que cumplan con la configuración solicitada";
  public options: Options = new Options();
  public buttons?: (record: any) => string;
  public buttonsAux: ButtonAux[] = [];

  public constructor(entity: Partial<MutableEntity> = {}) {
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
    } catch (e) {
      if (e instanceof Error) {
        console.error(e.message);
      }
      throw new Error("Error in format, check 'options'");
    }
  }
  private setContainer(entity: Partial<MutableEntity> = {}) {
    if (!("container" in entity) || typeof entity.container != "string") {
      throw new Error(`Error: The 'container' property is required and must be a string. Received value: ${entity.container}`);
    }
    this.container = entity.container;
  }
  private setData(entity: Partial<MutableEntity> = {}) {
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
  private setFilteredData() {
    this.filteredData = this.data.map((item, index) => ({
      ...item,
      mutable_index: index,
    }));
  }
  private setMessageIsEmpty(entity: Partial<MutableEntity>) {
    if ("messageIsEmpty" in entity && typeof entity.messageIsEmpty !== "string") {
      throw new Error(`Error: The 'messageIsEmpty' property is required and must be a string. Received value: ${entity.messageIsEmpty}`);
    }
    this.messageIsEmpty = entity.messageIsEmpty ?? this.messageIsEmpty;
  }
  private setOptions(entity: Partial<MutableEntity>) {
    if (typeof entity !== "object" || entity === null || Object.keys(entity).length === 0) {
      return;
    }
    this.options = new Options(entity.options);
  }
  private setButtons(entity: Partial<MutableEntity>) {
    if ("buttons" in entity && !(typeof entity.buttons == "function")) {
      throw new Error("If buttons is included this must be a function");
    } else {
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
  private setSelectableAll() {
    if (this.options.selectableAll) {
      this.data = this.data.map((item) => ({
        ...item,
        selectable: false,
      }));
    }
  }
  private setButtonsAux(entity: Partial<MutableEntity>) {
    if ("options" in entity) {
      if (Array.isArray(entity.buttonsAux)) {
        this.buttonsAux = [];
        entity.buttonsAux.forEach((item: Partial<ButtonAux>) => {
          try {
            const buttonAuxInstance = new ButtonAux(item);
            this.buttonsAux.push(buttonAuxInstance);
          } catch (error) {}
        });
      }
    }
  }

  //METHODS
  public getHeaders(data = this.data[0]) {
    return Object.keys(data);
  }
  private checkDataStructure<T extends Record<string, any>>(data: T[]): boolean {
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
  private removeColumns(removeColumns: string[]) {
    try {
      if (removeColumns.length > 0) {
        const columnsToRemove = new Set(removeColumns);
        this.data = this.data.map((record: any) => {
          return Object.fromEntries(Object.entries(record).filter(([key]) => !columnsToRemove.has(key)));
        });
      }
    } catch (e) {
      if (e instanceof Error) {
        console.error(`An error ocurred: ${e.message}`);
        throw `An error ocurred: ${e.message}`;
      }
    }
  }
  private isValidRenderFunction(func: Function): boolean {
    try {
      const result = func("test");
      if (typeof result !== "string") {
        return false;
      }

      return true;
    } catch (e) {
      return false;
    }
  }
}
export class Options {
  public scrollable: boolean = true;
  public sortableAll: boolean = true;
  public searchableAll: boolean = true;
  public filterableAll: boolean = false;
  public selectableAll: boolean = false;
  public hideColumns: string[] = [];
  public removeColumns: string[] = [];
  public columns: Column[] = [];
  public orderBy: OrderBy = new OrderBy();
  public paginator: Paginator = new Paginator();
  public exportable: Exportable = new Exportable();
  public constructor(Options: Partial<Options> = {}) {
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
  private setScrollable(Options: Partial<Options> = {}): void {
    this.scrollable = typeof Options.scrollable === "boolean" ? Options.scrollable : true;
  }
  private setSortableAll(Options: Partial<Options> = {}): void {
    this.sortableAll = typeof Options.sortableAll === "boolean" ? Options.sortableAll : true;
  }
  private setSearchableAll(Options: Partial<Options> = {}): void {
    this.searchableAll = typeof Options.searchableAll === "boolean" ? Options.searchableAll : true;
  }
  private setFilterableAll(Options: Partial<Options> = {}): void {
    this.filterableAll = typeof Options.filterableAll === "boolean" ? Options.filterableAll : false;
  }
  private setSelectableAll(Options: Partial<Options> = {}): void {
    this.selectableAll = typeof Options.selectableAll === "boolean" ? Options.selectableAll : false;
  }
  private setHideColumns(Options: Partial<Options> = {}): void {
    if ("hideColumns" in Options) {
      if (!Array.isArray(Options.hideColumns) || Options.hideColumns.some((item: any) => typeof item !== "string")) {
        throw new Error(`"The 'hideColumns' must be an array with all its properties of type string"`);
      }
      this.hideColumns = Options.hideColumns;
    }
  }
  private setRemoveColumns(Options: Partial<Options> = {}): void {
    if ("removeColumns" in Options) {
      if (!Array.isArray(Options.removeColumns) || Options.removeColumns.some((item: any) => typeof item !== "string")) {
        throw new Error(`"The 'removeColumns' must be an array with all its properties of type string"`);
      }
      this.removeColumns = Options.removeColumns;
    }
  }
  private setColumns(Options: Partial<Options> = {}): void {
    if ("columns" in Options) {
      if (!Array.isArray(Options.columns) || Options.columns.some((item: any) => typeof item !== "object")) {
        throw new Error("The 'columns' in 'options' must be an array .");
      } else {
        let pivoteColumn: Column = new Column();
        Options.columns.forEach((item: any) => {
          let isOk: boolean = pivoteColumn.toEvaluation(item);
          if (isOk) {
            this.columns = [...(this.columns ?? []), new Column(item)];
          }
        });
      }
    }
  }
  private setOrderBy(Options: Partial<Options> = {}) {
    if ("orderBy" in Options) {
      if (typeof Options === "object" && Options !== null && Object.keys(Options).length > 0) {
        this.orderBy = new OrderBy(Options.orderBy);
      }
    } else {
      this.orderBy = new OrderBy();
    }
  }
  private setPaginator(Options: Partial<Options> = {}) {
    if (typeof Options === "object" && Options !== null && Object.keys(Options).length > 0) {
      if ("paginator" in Options) {
        this.paginator = new Paginator(Options.paginator);
      }
    }
  }
  private setExportable(Options: Partial<Options> = {}) {
    if (typeof Options === "object" && Options !== null && Object.keys(Options).length > 0) {
      if ("exportable" in Options) {
        this.exportable = new Exportable(Options.exportable);
      }
    }
  }
}
export class OrderBy {
  public column: string = "";
  public order: string = "ASC";

  constructor(orderBy: Partial<OrderBy> = {}) {
    if (typeof orderBy !== "object" || orderBy === null || Object.keys(orderBy).length === 0) {
      return;
    }
    this.setColumn(orderBy);
    this.setOrder(orderBy);
  }

  private setColumn(orderBy: Partial<OrderBy> = {}): void {
    if (typeof orderBy.column !== "string" || orderBy.column.trim() === "") {
      throw new Error("The 'column' property is required and must be a non-empty string.");
    }
    this.column = orderBy.column;
  }

  private setOrder(orderBy: Partial<OrderBy> = {}): void {
    if (typeof orderBy.order === "string" && ["ASC", "DESC"].includes(orderBy.order)) {
      this.order = orderBy.order;
    }
  }
}
export class Paginator {
  public enabled: boolean = true;
  public recordsPerPage: number = 10;
  public optionsRecordsPerPage: number[] = [10, 20, 50, 100, 200];
  public page: number = 1;

  constructor(paginator: Partial<Paginator> = {}) {
    if (typeof paginator !== "object" || paginator === null || Object.keys(paginator).length === 0) {
      return;
    }
    this.setEnabled(paginator);
    this.setRecordsPerPage(paginator);
    this.setOptionsRecordsPerPage(paginator);
    this.setPage(paginator);
  }

  private setEnabled(paginator: Partial<Paginator> = {}): void {
    if ("enabled" in paginator && typeof paginator.enabled !== "boolean") {
      throw new Error("The 'enabled' property must be a boolean.");
    }
    this.enabled = paginator.enabled ?? this.enabled;
  }

  private setRecordsPerPage(paginator: Partial<Paginator> = {}): void {
    if ("recordsPerPage" in paginator && (typeof paginator.recordsPerPage !== "number" || paginator.recordsPerPage <= 0)) {
      throw new Error("The 'recordsPerPage' property must be a positive number.");
    }
    this.recordsPerPage = paginator.recordsPerPage ?? this.recordsPerPage;
  }

  private setOptionsRecordsPerPage(paginator: Partial<Paginator> = {}): void {
    if ("optionsRecordsPerPage" in paginator && (!Array.isArray(paginator.optionsRecordsPerPage) || paginator.optionsRecordsPerPage.some((item) => typeof item !== "number"))) {
      throw new Error("The 'optionsRecordsPerPage' property must be an array of numbers.");
    }
    this.optionsRecordsPerPage = paginator.optionsRecordsPerPage ?? this.optionsRecordsPerPage;
  }

  private setPage(paginator: Partial<Paginator> = {}): void {
    if ("page" in paginator && (typeof paginator.page !== "number" || paginator.page <= 0)) {
      throw new Error("The 'page' property must be a positive number.");
    }
    this.page = paginator.page ?? this.page;
  }
}
export class Exportable {
  active: boolean = false;
  formats: Array<"csv" | "excel" | "pdf" | "json"> = ["csv", "excel", "pdf", "json"];
  saveName: string = "";
  title: string = "";
  delimiter: string = "";
  timestamp: boolean = false;

  constructor(exportable: Partial<Exportable> = {}) {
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
  private setActive(exportable: Partial<Exportable> = {}): void {
    if (typeof exportable.active !== "boolean") {
      throw new Error('The "active" property must be of type boolean.');
    }
    this.active = exportable.active;
  }
  private setFormats(exportable: Partial<Exportable> = {}): void {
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
  private setSaveName(exportable: Partial<Exportable> = {}): void {
    if (typeof exportable.saveName !== "string") {
      throw new Error('The "saveName" property must be of type string.');
    }
    if (exportable.saveName.length > 100) {
      console.warn("The value of saveName exceeds 100 characters. It will be truncated to 50 characters.");
      this.saveName = exportable.saveName.slice(0, 50);
    } else {
      this.saveName = exportable.saveName;
    }
  }
  private setTitle(exportable: Partial<Exportable> = {}): void {
    if (typeof exportable.title !== "string") {
      throw new Error('The "title" property must be of type string.');
    }
    if (exportable.title.length > 50) {
      console.warn("The value of title exceeds 50 characters. It will be truncated to 50 characters.");
      this.title = exportable.title.slice(0, 50);
    } else {
      this.title = exportable.title;
    }
  }
  private setDelimiter(exportable: Partial<Exportable> = {}): void {
    if (typeof exportable.delimiter !== "string") {
      this.delimiter = ",";
    } else if (exportable.delimiter.length > 3) {
      throw new Error("The value of delimiter cannot exceed 3 characters.");
    } else {
      this.delimiter = exportable.delimiter;
    }
  }
  private setTimestamp(exportable: Partial<Exportable> = {}): void {
    if (typeof exportable.timestamp !== "boolean") {
      throw new Error('The "timestamp" property must be of type boolean.');
    }
    this.timestamp = exportable.timestamp;
  }
  public ExportLikeExcel(data: {}) {
    console.log("Exportando como Excel:", data);
    // ExcelFileGenerator.export(data as any[], "DatosExportados.xlsx");
  }
  public ExportLikeCSV(data: {}) {
    console.log("Exporting like CSV", data);
  }
  public ExportLikePDF(data: any[]) {}
  public ExportLikeJSON(data: {}) {
    console.log("Exporting like JSON", data);
  }
}
export class ButtonAux {
  public content: string = "";
  public classes: string = "";
  public toltip: string = "";
  public action?: (checkedList: object[]) => void;

  constructor(entity: Partial<ButtonAux> = {}) {
    if (typeof entity !== "object" || entity === null) {
      throw new Error("The input entity must be an object.");
    }
    this.setContent(entity);
    this.setClasses(entity);
    this.setTooltip(entity);
    this.setAction(entity);
  }

  private setContent(entity: Partial<ButtonAux> = {}): void {
    if ("content" in entity && typeof entity.content !== "string") {
      throw new Error("Content is required and must be a string");
    }
    this.content = entity.content ?? "Click me!";
  }

  private setClasses(entity: Partial<ButtonAux> = {}): void {
    if ("classes" in entity && typeof entity.classes !== "string") {
      throw new Error("Classes must be a string");
    }
    this.classes = entity.classes ?? "";
  }

  private setTooltip(entity: Partial<ButtonAux> = {}): void {
    if ("toltip" in entity && typeof entity.toltip !== "string") {
      throw new Error("Tooltip must be a string");
    }
    this.toltip = entity.toltip ?? "";
  }

  private setAction(entity: Partial<ButtonAux> = {}): void {
    if ("action" in entity && typeof entity.action !== "function") {
      throw new Error("Action must be a function");
    }
    this.action = entity.action;
  }
}
