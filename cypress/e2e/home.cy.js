describe('Homepage and simulator', () => {
  it('loads the home and simulator route', () => {
    cy.visit('/');
    cy.url().should('include', '/simulador');
    cy.contains('Simulador');
  });
});
