import Admin from './Admin';
import Api from './Api';
import Auth from './Auth';
import ContactController from './ContactController';
import Doctor from './Doctor';
import External from './External';
import IntakeFormController from './IntakeFormController';
import Patient from './Patient';
import Staff from './Staff';

const Controllers = {
    Api: Object.assign(Api, Api),
    Admin: Object.assign(Admin, Admin),
    ContactController: Object.assign(ContactController, ContactController),
    IntakeFormController: Object.assign(IntakeFormController, IntakeFormController),
    Auth: Object.assign(Auth, Auth),
    Patient: Object.assign(Patient, Patient),
    Staff: Object.assign(Staff, Staff),
    Doctor: Object.assign(Doctor, Doctor),
    External: Object.assign(External, External),
};

export default Controllers;
