<?php

namespace Axioma\EmailTemplateBundle\Admin;

use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\FieldDescription\FieldDescriptionInterface;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Route\RouteCollection;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

/**
 * Email templates admin
 */
class EmailTemplateAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'email_template';
    protected $baseRoutePattern = 'email_template';
    protected $classnameLabel = 'email_template';

    /**
     * Is debug mode enabled
     *
     * @return bool
     */
    protected function isDebugMode()
    {
        return $this->getConfigurationPool()
            ->getContainer()
            ->getParameter('kernel.debug');
    }

    /**
     * Get administer icon
     *
     * @return string
     */
    public function getIcon()
    {
        return 'bundles/emailtemplate/icons/email.png';
    }

    /**
     * {@inheritDoc}
     */
    public function getBatchActions()
    {
        return array();
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
        $mapper
            ->add('keyword')
            ->add('description')
            ->add('subject')
            ->add('turnOffSending')
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword')
            ->add('description')
            ->add('subject')
            ->add('turnOffSending', FieldDescriptionInterface::TYPE_CHOICE, [
                'choices' => [
                    true => 'Да',
                    false => 'Нет',
                ]
            ])
            ->add('_action', '_action', array(
                'actions' => array(
                    'edit' => array()
                )
            ))
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $emailTemplate = $this->getSubject();

        $help = '';
        $variables = unserialize($emailTemplate->getVariables());
        if($variables)
        {
            $help = '<b>' . $this->translator->trans('Available variables') . '</b>:<br />%' . implode('%<br />%', $variables) . '%';
        }

        $formMapper
            ->add('keyword', null, array(
                'disabled' => $this->isDebugMode() ? false : true,
            ))
            ->add('description', null, array(
                'disabled' => $this->isDebugMode() ? false : true,
            ))
            ->add('subject')
            ->add('content', TextareaType::class, array(
				'required' => false,
                'attr' => array('class' => 'tinymce')
            ))
            ->add('turnOffSending')
            ->setHelps(array(
                    'subject' => $help,
                    'content' => $help
                ))
        ;
    }

    /**
     * {@inheritDoc}
     */
    public function configureRoutes(RouteCollection $route)
    {
        $route->remove('delete');

        if (!$this->isDebugMode()) {
            $route->remove('create');
        }
    }
}
