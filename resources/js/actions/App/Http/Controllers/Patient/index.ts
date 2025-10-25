import PatientDashboardController from './PatientDashboardController';
import PatientIntakeFormController from './PatientIntakeFormController';

const Patient = {
    PatientDashboardController: Object.assign(PatientDashboardController, PatientDashboardController),
    PatientIntakeFormController: Object.assign(PatientIntakeFormController, PatientIntakeFormController),
};

export default Patient;
