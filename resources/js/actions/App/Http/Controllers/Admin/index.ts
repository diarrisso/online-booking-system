import MedicalCertificateController from './MedicalCertificateController'
import DashboardController from './DashboardController'
import AppointmentController from './AppointmentController'
import PatientController from './PatientController'
import PatientDocumentController from './PatientDocumentController'
import DoctorController from './DoctorController'
import TimeSlotController from './TimeSlotController'
import SettingsController from './SettingsController'
import AppearanceSettingsController from './AppearanceSettingsController'
import MedicalRecordController from './MedicalRecordController'
import InvoiceController from './InvoiceController'
import RecurringInvoiceController from './RecurringInvoiceController'
import PrescriptionController from './PrescriptionController'
import PatientHistoryController from './PatientHistoryController'
import PrescriptionTemplateController from './PrescriptionTemplateController'
import AccessLogsController from './AccessLogsController'
import PatientConsentsController from './PatientConsentsController'
import DataRetentionController from './DataRetentionController'
import WaitingRoomController from './WaitingRoomController'
import MedicalInventoryController from './MedicalInventoryController'
import SupplierController from './SupplierController'
import PaymentController from './PaymentController'
import NotificationPreferenceController from './NotificationPreferenceController'
import GdprController from './GdprController'
import AccountingExportController from './AccountingExportController'
import IntakeFormManagementController from './IntakeFormManagementController'

const Admin = {
    MedicalCertificateController: Object.assign(MedicalCertificateController, MedicalCertificateController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    PatientController: Object.assign(PatientController, PatientController),
    PatientDocumentController: Object.assign(PatientDocumentController, PatientDocumentController),
    DoctorController: Object.assign(DoctorController, DoctorController),
    TimeSlotController: Object.assign(TimeSlotController, TimeSlotController),
    SettingsController: Object.assign(SettingsController, SettingsController),
    AppearanceSettingsController: Object.assign(AppearanceSettingsController, AppearanceSettingsController),
    MedicalRecordController: Object.assign(MedicalRecordController, MedicalRecordController),
    InvoiceController: Object.assign(InvoiceController, InvoiceController),
    RecurringInvoiceController: Object.assign(RecurringInvoiceController, RecurringInvoiceController),
    PrescriptionController: Object.assign(PrescriptionController, PrescriptionController),
    PatientHistoryController: Object.assign(PatientHistoryController, PatientHistoryController),
    PrescriptionTemplateController: Object.assign(PrescriptionTemplateController, PrescriptionTemplateController),
    AccessLogsController: Object.assign(AccessLogsController, AccessLogsController),
    PatientConsentsController: Object.assign(PatientConsentsController, PatientConsentsController),
    DataRetentionController: Object.assign(DataRetentionController, DataRetentionController),
    WaitingRoomController: Object.assign(WaitingRoomController, WaitingRoomController),
    MedicalInventoryController: Object.assign(MedicalInventoryController, MedicalInventoryController),
    SupplierController: Object.assign(SupplierController, SupplierController),
    PaymentController: Object.assign(PaymentController, PaymentController),
    NotificationPreferenceController: Object.assign(NotificationPreferenceController, NotificationPreferenceController),
    GdprController: Object.assign(GdprController, GdprController),
    AccountingExportController: Object.assign(AccountingExportController, AccountingExportController),
    IntakeFormManagementController: Object.assign(IntakeFormManagementController, IntakeFormManagementController),
}

export default Admin