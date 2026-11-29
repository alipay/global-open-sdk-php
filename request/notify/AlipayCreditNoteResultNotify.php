<?php

namespace Request\notify;

/** CREDIT_NOTE_RESULT payload. Delivery notify_id belongs to the outer envelope. */
class AlipayCreditNoteResultNotify extends AlipayNotify
{
    /** @var string|null Merchant credit note creation request ID shared by all events for a credit note. Deduplicate deliveries using outer notify_id. */
    public $creditNoteRequestId;

    /** @var string|null Lifecycle event: CREATED, VOIDED, REFUND_SUCCEEDED, or REFUND_FAILED. */
    public $creditNoteNotificationType;

    /** @var string|null Customer ID associated with the credit note. */
    public $customerId;

    /** @var \Model\CreditNoteNotificationInfo|null Credit note notification projection. Detail-only merchant metadata is not included. */
    public $creditNote;

    /** @var \Model\NotifyInvoiceInfo|null Associated invoice context and cumulative credit note amounts, captured at the event time. */
    public $invoice;

    /** @return string|null */
    public function getCreditNoteRequestId()
    {
        return $this->creditNoteRequestId;
    }

    /** @param string|null $creditNoteRequestId */
    public function setCreditNoteRequestId($creditNoteRequestId)
    {
        $this->creditNoteRequestId = $creditNoteRequestId;
    }

    /** @return string|null */
    public function getCreditNoteNotificationType()
    {
        return $this->creditNoteNotificationType;
    }

    /** @param string|null $creditNoteNotificationType */
    public function setCreditNoteNotificationType($creditNoteNotificationType)
    {
        $this->creditNoteNotificationType = $creditNoteNotificationType;
    }

    /** @return string|null */
    public function getCustomerId()
    {
        return $this->customerId;
    }

    /** @param string|null $customerId */
    public function setCustomerId($customerId)
    {
        $this->customerId = $customerId;
    }

    /** @return \Model\CreditNoteNotificationInfo|null */
    public function getCreditNote()
    {
        return $this->creditNote;
    }

    /** @param \Model\CreditNoteNotificationInfo|null $creditNote */
    public function setCreditNote($creditNote)
    {
        $this->creditNote = $creditNote;
    }

    /** @return \Model\NotifyInvoiceInfo|null */
    public function getInvoice()
    {
        return $this->invoice;
    }

    /** @param \Model\NotifyInvoiceInfo|null $invoice */
    public function setInvoice($invoice)
    {
        $this->invoice = $invoice;
    }
}
