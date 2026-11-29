<?php

namespace Model;

/** Current credit note notification projection. */
class CreditNoteNotificationItem
{
    /** @var string|null Credit note item business identifier. */
    public $creditNoteItemId;

    /** @var string|null Line item type: INVOICE_LINE_ITEM or CUSTOM_LINE_ITEM. */
    public $type;

    /** @var string|null Referenced invoice item ID, present only for INVOICE_LINE_ITEM. */
    public $invoiceItemId;

    /** @var string|null Line item description; required for CUSTOM_LINE_ITEM. */
    public $description;

    /** @var int|null Quantity credited, from 1 to 999; present only in quantity mode. */
    public $quantity;

    /** @var string|null Money flow: C credits the customer; D debits the customer. Always populated; service defaults to C at creation. D itemAmount is subtracted from the credit total. */
    public $direction;

    /** @var \Model\Amount|null Unit amount in quantity mode: system-resolved for INVOICE_LINE_ITEM, merchant-supplied for CUSTOM_LINE_ITEM. */
    public $unitAmount;

    /** @var \Model\Amount|null Line item amount; quantity mode derives unitAmount times quantity. D items subtract this magnitude from the credit total. */
    public $itemAmount;

    /** @return string|null */
    public function getCreditNoteItemId()
    {
        return $this->creditNoteItemId;
    }

    /** @param string|null $creditNoteItemId */
    public function setCreditNoteItemId($creditNoteItemId)
    {
        $this->creditNoteItemId = $creditNoteItemId;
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
    public function getInvoiceItemId()
    {
        return $this->invoiceItemId;
    }

    /** @param string|null $invoiceItemId */
    public function setInvoiceItemId($invoiceItemId)
    {
        $this->invoiceItemId = $invoiceItemId;
    }

    /** @return string|null */
    public function getDescription()
    {
        return $this->description;
    }

    /** @param string|null $description */
    public function setDescription($description)
    {
        $this->description = $description;
    }

    /** @return int|null */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /** @param int|null $quantity */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;
    }

    /** @return string|null */
    public function getDirection()
    {
        return $this->direction;
    }

    /** @param string|null $direction */
    public function setDirection($direction)
    {
        $this->direction = $direction;
    }

    /** @return \Model\Amount|null */
    public function getUnitAmount()
    {
        return $this->unitAmount;
    }

    /** @param \Model\Amount|null $unitAmount */
    public function setUnitAmount($unitAmount)
    {
        $this->unitAmount = $unitAmount;
    }

    /** @return \Model\Amount|null */
    public function getItemAmount()
    {
        return $this->itemAmount;
    }

    /** @param \Model\Amount|null $itemAmount */
    public function setItemAmount($itemAmount)
    {
        $this->itemAmount = $itemAmount;
    }
}
