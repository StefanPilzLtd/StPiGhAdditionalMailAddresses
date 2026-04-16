<?php

declare(strict_types=1);
/*
 * (c) Stefan Pilz Ltd. <plugins@stefanpilz.ltd>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace StPiGh\AdditionalMailAddresses\Storefront\Controller;

use Shopware\Core\Checkout\Customer\CustomerEntity;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\PlatformRequest;
use Shopware\Storefront\Controller\StorefrontController;
use Shopware\Storefront\Framework\Routing\StorefrontRouteScope;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;


#[Route(defaults: [PlatformRequest::ATTRIBUTE_ROUTE_SCOPE => [StorefrontRouteScope::ID]])]
class AdditionalEmailsController extends StorefrontController
{
    public function __construct(
        #[Autowire(service: 'customer.repository')] private readonly EntityRepository $customerRepository,
        #[Autowire(service: 'translator')] private readonly TranslatorInterface $translator
    )
    {
    }

    #[Route(
        path: '/account/additional-emails',
        name: 'frontend.account.stpi.additional_emails.page',
        defaults: [PlatformRequest::ATTRIBUTE_LOGIN_REQUIRED => true],
        methods: ['GET']
    )]
    public function additionalEmails(Request $request, SalesChannelContext $salesChannelContext): Response
    {
        $customer = $salesChannelContext->getCustomer();

        if (!$customer) {
            $this->addFlash(self::DANGER, $this->translator->trans('StPiGhAdditionalMailAddresses.messages.login'));
            return $this->redirectToRoute('frontend.account.login.page');
        }

        $customFields = $customer->getCustomFields();
        $additionalEmails = [];
        for ($i = 0; $i <= 2; $i++) {
            $additionalEmails[$i] = [
                'stpi_additional_mailaddresses_mail_' . $i => $customFields['stpi_additional_mailaddresses_mail_' . $i] ?? '',
                'stpi_additional_mailaddresses_mail_' . $i . '_payment_status' => $customFields['stpi_additional_mailaddresses_mail_' . $i . '_payment_status'] ?? '0',
                'stpi_additional_mailaddresses_mail_' . $i . '_order_status' => $customFields['stpi_additional_mailaddresses_mail_' . $i . '_order_status'] ?? '0',
                'stpi_additional_mailaddresses_mail_' . $i . '_delivery_status' => $customFields['stpi_additional_mailaddresses_mail_' . $i . '_delivery_status'] ?? '0',
            ];
        }

        return $this->render('@StPiGhAdditionalMailAddresses/storefront/page/account/additional_emails/account-layout.html.twig', [
            'additionalEmails' => $additionalEmails,
        ]);
    }

    #[Route(
        path: '/account/additional-emails/save',
        name: 'frontend.stpi.additional_emails.save',
        defaults: [PlatformRequest::ATTRIBUTE_LOGIN_REQUIRED => true],
        methods: ['POST']
    )]
    public function saveAdditionalEmails(Request $request, SalesChannelContext $salesChannelContext): Response
    {
        $customer = $salesChannelContext->getCustomer();

        if (!$customer) {
            $this->addFlash(self::DANGER, $this->translator->trans('StPiGhAdditionalMailAddresses.messages.login'));
            return $this->redirectToRoute('frontend.account.login.page');
        }

        $customFields = $customer->getCustomFields() ?? [];
        $additionalEmails = array();
        $i = 0;
        foreach ($request->request->all() as $key => $additionalEmail)
        {
            $defaults = [
                'stpi_additional_mailaddresses_mail_' . $i  => '',
                'stpi_additional_mailaddresses_mail_' . $i . '_payment_status' => false,
                'stpi_additional_mailaddresses_mail_' . $i . '_order_status' => false,
                'stpi_additional_mailaddresses_mail_' . $i . '_delivery_status' => false,
            ];

            foreach ($defaults as $field => $defaultValue) {
                if(isset($additionalEmail[$field]) && is_bool($defaultValue)){
                    $additionalEmails[$field] = (bool) $additionalEmail[$field]; // for checkboxes
                }else{
                    $additionalEmails[$field] = $additionalEmail[$field] ?? $defaultValue;
                }
            }

            $i++;
        }

        $context = Context::createDefaultContext();
        $data = [
            'id' => $customer->getId(),
            'customFields' => array_merge($customFields, $additionalEmails)
        ];
        $entityWrittenContainerEvent = $this->customerRepository->update([$data], $context);

        if(!empty($entityWrittenContainerEvent->getErrors())){
            $this->addFlash(self::DANGER,$this->translator->trans('StPiGhAdditionalMailAddresses.messages.saveAdditionalEmails.danger'));
        }else{
            $this->addFlash(self::SUCCESS,$this->translator->trans('StPiGhAdditionalMailAddresses.messages.saveAdditionalEmails.success'));
        }

        return $this->redirectToRoute('frontend.account.stpi.additional_emails.page');
    }
}
