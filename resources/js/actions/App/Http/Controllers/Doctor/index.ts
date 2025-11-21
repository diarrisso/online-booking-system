import AppointmentController from './AppointmentController';
import ConsultationController from './ConsultationController';
import DashboardController from './DashboardController';
import PatientController from './PatientController';
import PatientSearchController from './PatientSearchController';
import ProfileController from './ProfileController';

const Doctor = {
    PatientSearchController: Object.assign(PatientSearchController, PatientSearchController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    PatientController: Object.assign(PatientController, PatientController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    ConsultationController: Object.assign(ConsultationController, ConsultationController),
    ProfileController: Object.assign(ProfileController, ProfileController),
};

export default Doctor;
