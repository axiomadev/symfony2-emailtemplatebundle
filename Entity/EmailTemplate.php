<?php

namespace Axioma\EmailTemplateBundle\Entity;

use Doctrine\ORM\Mapping AS ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Entity
 * @ORM\Table(name="email_templates", indexes={
 *      @ORM\Index(name="email_template_key_idx", columns={"keyword"})
 * })
 * @ORM\HasLifecycleCallbacks
 * @UniqueEntity("keyword")
 */
class EmailTemplate
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\Column(name="keyword", type="string", length=255, unique=true)
     * @Assert\NotBlank
     * @Assert\Length(
     *      max="255"
     * )
     */
    protected $keyword;

    /**
     * @ORM\Column(name="description", type="string", length=255)
     * @Assert\NotBlank
     * @Assert\Length(
     *      max="255"
     * )
     */
    protected $description;

    /**
     * @ORM\Column(name="subject", type="string", length=255)
     * @Assert\NotBlank
     * @Assert\Length(
     *      max="255"
     * )
     */
    protected $subject;

    /**
     * @ORM\Column(name="content", type="text")
     * @Assert\NotBlank
     */
    protected $content;

    /**
     * @ORM\Column(name="variables", type="string", length=255, nullable=true)
     */
    protected $variables;

    /**
     * @ORM\Column(type="boolean", nullable=true, name="turn_off_sending", options={"default": 0})
     */
    protected $turnOffSending = false;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime")
     */
    private $createdAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="updated_at", type="datetime")
     */
    private $updatedAt;

    /**
     * Construct
     */
    public function __construct()
    {
    }

    /**
     * Get id
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set keyword
     *
     * @param string $keyword
     * @return EmailTemplate
     */
    public function setKeyword($keyword)
    {
        $this->keyword = $keyword;

        return $this;
    }

    /**
     * Get keyword
     *
     * @return string
     */
    public function getKeyword()
    {
        return $this->keyword;
    }

    /**
     * Set description
     *
     * @param string $description
     * @return EmailTemplate
     */
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set subject
     *
     * @param string $subject
     * @return EmailTemplate
     */
    public function setSubject($subject)
    {
        $this->subject = $subject;

        return $this;
    }

    /**
     * Get subject
     *
     * @return string
     */
    public function getSubject()
    {
        return $this->subject;
    }

    /**
     * Set content
     *
     * @param string $content
     * @return EmailTemplate
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Get content
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set variables
     *
     * @param string $variables
     * @return EmailTemplate
     */
    public function setVariables($variables)
    {
        $this->variables = $variables;

        return $this;
    }

    /**
     * Get variables
     *
     * @return string
     */
    public function getVariables()
    {
        return $this->variables;
    }

    public function isTurnOffSending(): bool
    {
        return $this->turnOffSending;
    }

    public function setTurnOffSending(bool $turnOffSending): void
    {
        $this->turnOffSending = $turnOffSending;
    }

    /**
     * @ORM\PrePersist
     */
    public function setCreatedAt()
    {
        $this->createdAt = new \Datetime();
    }

    /**
     * Get createdAt
     *
     * @return \DateTime
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * @ORM\PreUpdate
     * @ORM\PrePersist
     */
    public function setUpdatedAt()
    {
        $this->updatedAt = new \Datetime();
    }

    /**
     * Get updatedAt
     *
     * @return \DateTime
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return '' . $this->description;
    }
}
