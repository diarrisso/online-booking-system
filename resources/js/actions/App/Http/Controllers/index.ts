import Admin from './Admin';
import Api from './Api';
import ContactController from './ContactController';
import Doctor from './Doctor';
import IntakeFormController from './IntakeFormController';
import Patient from './Patient';

const Controllers = {
    Api: Object.assign(Api, Api),
    Admin: Object.assign(Admin, Admin),
    ContactController: Object.assign(ContactController, ContactController),
    IntakeFormController: Object.assign(IntakeFormController, IntakeFormController),
    Patient: Object.assign(Patient, Patient),
    Doctor: Object.assign(Doctor, Doctor),
};

export default Controllers;
