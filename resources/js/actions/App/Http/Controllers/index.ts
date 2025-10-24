import Api from './Api'
import Admin from './Admin'
import ContactController from './ContactController'
import IntakeFormController from './IntakeFormController'
import Patient from './Patient'
import Doctor from './Doctor'

const Controllers = {
    Api: Object.assign(Api, Api),
    Admin: Object.assign(Admin, Admin),
    ContactController: Object.assign(ContactController, ContactController),
    IntakeFormController: Object.assign(IntakeFormController, IntakeFormController),
    Patient: Object.assign(Patient, Patient),
    Doctor: Object.assign(Doctor, Doctor),
}

export default Controllers