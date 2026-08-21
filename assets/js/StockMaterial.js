class StockMaterial {
    /*
     * @params listStock, listNeed Array of Object
     */
    constructor(listStock=[], listNeed=[]) {
        this._listStock = listStock;
        this._listNeed = listNeed;
        this.errorIdMaterial = '';
    }
  
    addStock(newStockArray) {
        newStockArray.forEach(newStock => {
            const existingStockIndex = this._listStock.findIndex(stock => stock.idMaterial === newStock.idMaterial);
            if (existingStockIndex !== -1) {
                this._listStock[existingStockIndex] = newStock; // Replace the existing stock
            } else {
                this._listStock.push(newStock); // Add new stock
            }
        });
    }
  
    addMaterial(listNeed) {
        listNeed.forEach(({ idMaterial, quantity }) => {
            const existingMaterial = this._listNeed.find((need) => need.idMaterial === idMaterial);
            if (existingMaterial) {
                existingMaterial.quantity += quantity;
            } else {
                this._listNeed.push({ idMaterial, quantity });
            }
        });
    }
  
    checkStock(idMaterial) {
        const stockItem = this._listStock.find((stock) => stock.idMaterial === idMaterial);
        return stockItem ? stockItem.quantity : 0;
    }
  
    getTotal(idMaterial) {
        const needItem = this._listNeed.find((need) => need.idMaterial === idMaterial);
        return needItem ? needItem.quantity : 0;
    }
  
    validate() {
        let isValid = true;
  
        this._listNeed.forEach((need) => {
            const stockItem = this._listStock.find((stock) => stock.idMaterial === need.idMaterial);
  
            if (!stockItem || parseFloat(stockItem.quantity) < parseFloat(need.quantity)) {
                isValid = false;
                this.errorIdMaterial = stockItem.idMaterial
            }
        });
  
    return isValid;
    }
   

}
