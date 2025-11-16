import AgendaController from './AgendaController'
import WaitingRoomController from './WaitingRoomController'
import AppointmentController from './AppointmentController'

const Doctor = {
    AgendaController: Object.assign(AgendaController, AgendaController),
    WaitingRoomController: Object.assign(WaitingRoomController, WaitingRoomController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
}

export default Doctor