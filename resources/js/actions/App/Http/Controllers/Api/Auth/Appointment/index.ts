import AppointmentController from './AppointmentController';
import InsuranceController from './InsuranceController';

const Appointment = {
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    InsuranceController: Object.assign(InsuranceController, InsuranceController),
};

export default Appointment;
