<?php

namespace Model;

/** Current credit note notification projection. */
class CreditNoteNotificationInfo
{
    /** @var string|null Antom credit note identifier. */
    public $creditNoteId;

    /** @var string|null Credit note type: PRE_PAYMENT against an OPEN invoice, or POST_PAYMENT against a PAID invoice. */
    public $type;

    /** @var string|null Credit note state: ISSUED, PROCESSING, REFUNDED, REFUND_FAILED, or VOIDED. */
    public $status;

    /** @var \Model\Amount|null Total credit amount in minor currency units. */
    public $totalAmount;

    /** @var \Model\Amount|null Saved planned original-method refund for refund-bearing POST_PAYMENT; absent/null for note-only POST_PAYMENT and PRE_PAYMENT. This amount does not prove completion. */
    public $refundAmount;

    /** @var string|null Saved refund progress: REFUND_INITIATED, REFUND_SUCCEEDED, or REFUND_FAILED. Absent/null before progress or for note-only notes; PRE_PAYMENT uses NOT_APPLICABLE where represented. */
    public $refundStatus;

    /** @var string|null Saved payment-system refund reference when obtained; absent/null beforehand, for note-only POST_PAYMENT and PRE_PAYMENT. A reference alone does not prove success. */
    public $refundId;

    /** @var string|null Original-method refund routing REFUND. Present when provided at creation; otherwise absent/null. */
    public $refundDestination;

    /** @var string|null Structured reason: DUPLICATE, FRAUDULENT, ORDER_CHANGE, PRODUCT_UNSATISFACTORY, PRICE_ADJUSTMENT, or OTHER. */
    public $reason;

    /** @var string|null Merchant-authored free-text reason; may contain merchant-controlled PII. */
    public $reasonDescription;

    /** @var string|null Merchant-authored customer-visible credit note PDF note; may contain merchant-controlled PII. */
    public $memo;

    /** @var string|null Effective date as ISO 8601 UTC midnight text. */
    public $effectiveDate;

    /** @var string|null ISO 8601 timestamp when the credit note was issued. */
    public $issuedAt;

    /** @var string|null ISO 8601 timestamp when refund was confirmed, present when status is REFUNDED. */
    public $refundedAt;

    /** @var string|null ISO 8601 timestamp when voided, present when status is VOIDED. */
    public $voidedAt;

    /** @var string|null ISO 8601 creation timestamp shared by all events for a credit note. Order lifecycle events using outer notify_time. */
    public $createdAt;

    /** @var \Model\CreditNoteNotificationItem[]|null Credit note line items; [] when none, maximum 100. */
    public $items;

    /** @return string|null */
    public function getCreditNoteId()
    {
        return $this->creditNoteId;
    }

    /** @param string|null $creditNoteId */
    public function setCreditNoteId($creditNoteId)
    {
        $this->creditNoteId = $creditNoteId;
    }

    /** @return string|null */
    public function getType()
    {
        return $this->type;
    }

    /** @param string|null $type */
    public function setType($type)
    {
        $this->type = $type;
    }

    /** @return string|null */
    public function getStatus()
    {
        return $this->status;
    }

    /** @param string|null $status */
    public function setStatus($status)
    {
        $this->status = $status;
    }

    /** @return \Model\Amount|null */
    public function getTotalAmount()
    {
        return $this->totalAmount;
    }

    /** @param \Model\Amount|null $totalAmount */
    public function setTotalAmount($totalAmount)
    {
        $this->totalAmount = $totalAmount;
    }

    /** @return \Model\Amount|null */
    public function getRefundAmount()
    {
        return $this->refundAmount;
    }

    /** @param \Model\Amount|null $refundAmount */
    public function setRefundAmount($refundAmount)
    {
        $this->refundAmount = $refundAmount;
    }

    /** @return string|null */
    public function getRefundStatus()
    {
        return $this->refundStatus;
    }

    /** @param string|null $refundStatus */
    public function setRefundStatus($refundStatus)
    {
        $this->refundStatus = $refundStatus;
    }

    /** @return string|null */
    public function getRefundId()
    {
        return $this->refundId;
    }

    /** @param string|null $refundId */
    public function setRefundId($refundId)
    {
        $this->refundId = $refundId;
    }

    /** @return string|null */
    public function getRefundDestination()
    {
        return $this->refundDestination;
    }

    /** @param string|null $refundDestination */
    public function setRefundDestination($refundDestination)
    {
        $this->refundDestination = $refundDestination;
    }

    /** @return string|null */
    public function getReason()
    {
        return $this->reason;
    }

    /** @param string|null $reason */
    public function setReason($reason)
    {
        $this->reason = $reason;
    }

    /** @return string|null */
    public function getReasonDescription()
    {
        return $this->reasonDescription;
    }

    /** @param string|null $reasonDescription */
    public function setReasonDescription($reasonDescription)
    {
        $this->reasonDescription = $reasonDescription;
    }

    /** @return string|null */
    public function getMemo()
    {
        return $this->memo;
    }

    /** @param string|null $memo */
    public function setMemo($memo)
    {
        $this->memo = $memo;
    }

    /** @return string|null */
    public function getEffectiveDate()
    {
        return $this->effectiveDate;
    }

    /** @param string|null $effectiveDate */
    public function setEffectiveDate($effectiveDate)
    {
        $this->effectiveDate = $effectiveDate;
    }

    /** @return string|null */
    public function getIssuedAt()
    {
        return $this->issuedAt;
    }

    /** @param string|null $issuedAt */
    public function setIssuedAt($issuedAt)
    {
        $this->issuedAt = $issuedAt;
    }

    /** @return string|null */
    public function getRefundedAt()
    {
        return $this->refundedAt;
    }

    /** @param string|null $refundedAt */
    public function setRefundedAt($refundedAt)
    {
        $this->refundedAt = $refundedAt;
    }

    /** @return string|null */
    public function getVoidedAt()
    {
        return $this->voidedAt;
    }

    /** @param string|null $voidedAt */
    public function setVoidedAt($voidedAt)
    {
        $this->voidedAt = $voidedAt;
    }

    /** @return string|null */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /** @param string|null $createdAt */
    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;
    }

    /** @return \Model\CreditNoteNotificationItem[]|null */
    public function getItems()
    {
        return $this->items;
    }

    /** @param \Model\CreditNoteNotificationItem[]|null $items */
    public function setItems($items)
    {
        $this->items = $items;
    }
}
