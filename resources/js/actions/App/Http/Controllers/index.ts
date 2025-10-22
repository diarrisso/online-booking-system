import Api from './Api'
import Admin from './Admin'
import Patient from './Patient'

const Controllers = {
    Api: Object.assign(Api, Api),
    Admin: Object.assign(Admin, Admin),
    Patient: Object.assign(Patient, Patient),
}

export default Controllers