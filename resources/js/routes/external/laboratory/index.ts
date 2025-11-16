import results from './results'
import orders from './orders'
import patients from './patients'

const laboratory = {
    results: Object.assign(results, results),
    orders: Object.assign(orders, orders),
    patients: Object.assign(patients, patients),
}

export default laboratory