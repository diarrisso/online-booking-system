import AgendaController from './AgendaController';
import AppointmentController from './AppointmentController';
import WaitingRoomController from './WaitingRoomController';

const Doctor = {
    AgendaController: Object.assign(AgendaController, AgendaController),
    WaitingRoomController: Object.assign(WaitingRoomController, WaitingRoomController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
};

export default Doctor;
